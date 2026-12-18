<?php

namespace App\Console\Commands;

use GdImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use RuntimeException;

/**
 * Builds optimised, responsive production images from the sources in
 * resources/images/source into public/images using PHP GD only.
 *
 * Usage: php artisan site:images
 *
 * Output names: {name}-{ratio}-{width}.{avif,webp}, where ratio is the
 * crop (e.g. "4x5", "3x2"), or {name}-{width} for full frame images.
 * Replace any source file with a client photo of the same name and rerun.
 */
class BuildSiteImages extends Command
{
    protected $signature = 'site:images {--quality-webp=72 : WebP quality} {--quality-avif=48 : AVIF quality} {--only= : Build one group only (hero, banners or logo)}';

    protected $description = 'Generate responsive AVIF/WebP images for the website';

    /** Focal points (0..1) for crops, keyed by source filename without extension. */
    /** Lowest quality the budget loop may use, per format. */
    private const QUALITY_FLOOR = ['avif' => 36, 'webp' => 56, 'png' => 9];

    private const FOCUS = [
        'pi-claims-surveys' => [0.32, 0.5],
        'hull-machinery-surveys' => [0.5, 0.55],
        'lashing-dunnage-verification' => [0.5, 0.45],
        'ship-management-tmsa-audits' => [0.45, 0.5],
        'coastal-oil-terminal' => [0.72, 0.6],
        'bridge-helm' => [0.42, 0.5],
    ];

    /**
     * Inner page banners (Services, About, Contact): full width photo behind the page header.
     * Built from the existing sources: banner name => [source, wide focus, mobile focus].
     */
    private const BANNERS = [
        'services' => ['services/cargo-inspection-port-captaincy.jpg', [0.5, 0.42], [0.42, 0.5]],
        'about' => ['photos/coastal-oil-terminal.jpg', [0.5, 0.42], [0.76, 0.55]],
        'contact' => ['photos/bridge-helm.jpg', [0.5, 0.4], [0.46, 0.5]],
    ];

    public function handle(): int
    {
        $source = resource_path('images/source');
        $out = public_path('images');
        foreach (['services', 'photos', 'team', 'og', 'banners'] as $dir) {
            File::ensureDirectoryExists("{$out}/{$dir}");
        }

        if ($this->option('only') === 'logo') {
            $this->logos($source, $out);

            return self::SUCCESS;
        }

        // Banners: 12:5 for screens 768px and wider (the CSS crops to the 360 to 420px band),
        // 4:5 for phones. They sit under a dark overlay, so the default quality is ample.
        if (in_array($this->option('only'), [null, 'banners'], true)) {
            foreach (self::BANNERS as $name => [$file, $wideFocus, $mobileFocus]) {
                $this->variants("{$source}/{$file}", "{$out}/banners/{$name}-12x5", [960, 1440, 1920], [12, 5], $wideFocus);
                $this->variants("{$source}/{$file}", "{$out}/banners/{$name}-4x5", [480, 800], [4, 5], $mobileFocus);
            }
            if ($this->option('only') === 'banners') {
                return self::SUCCESS;
            }
        }

        // Hero: full 16:9 frame for landscape screens, portrait crop around the bow for portrait screens.
        // It is the LCP image, so it gets higher quality and a light sharpen after downscaling.
        $hero = $source.'/hero-ship.png';
        $heroOptions = ['avif' => 62, 'webp' => 82, 'sharpen' => true];
        $this->variants($hero, $out.'/hero-ship', [960, 1440, 1920, 2560], null, null, ['avif', 'webp'], $heroOptions);
        // Portrait tablets (aspect 0.65 to 1) get a wider 3:4 crop so the whole bow stays in frame.
        $this->variants($hero, $out.'/hero-ship-tablet', [768, 1148], [3, 4], [0.5, 0.5], ['avif', 'webp'], $heroOptions);
        $this->variants($hero, $out.'/hero-ship-portrait', [480, 768, 918], [3, 5], [0.5, 0.5], ['avif', 'webp'], $heroOptions);
        $this->socialImage($hero, $out.'/og/home.jpg', [0.5, 0.5]);
        if ($this->option('only') === 'hero') {
            return self::SUCCESS;
        }

        foreach (File::files($source.'/services') as $file) {
            $name = $file->getFilenameWithoutExtension();
            // Card sizes (up to 640px) must stay within the 60 KB service image budget.
            $budget = ['budget_kb' => 60, 'budget_max_width' => 640];
            $this->variants($file->getPathname(), "{$out}/services/{$name}-4x5", [400, 560, 640, 800], [4, 5], self::FOCUS[$name] ?? null, ['avif', 'webp'], $budget);
            $this->variants($file->getPathname(), "{$out}/services/{$name}-3x2", [480, 800, 1200], [3, 2], self::FOCUS[$name] ?? null, ['avif', 'webp'], $budget);
            $this->socialImage($file->getPathname(), "{$out}/og/{$name}.jpg", self::FOCUS[$name] ?? [0.5, 0.5]);
        }

        foreach (File::files($source.'/photos') as $file) {
            $name = $file->getFilenameWithoutExtension();
            $this->variants($file->getPathname(), "{$out}/photos/{$name}-3x2", [800, 1280, 1600], [3, 2], self::FOCUS[$name] ?? null);
            $this->variants($file->getPathname(), "{$out}/photos/{$name}-4x5", [640, 960], [4, 5], self::FOCUS[$name] ?? null);
        }

        foreach (File::files($source.'/team') as $file) {
            $this->variants($file->getPathname(), "{$out}/team/".$file->getFilenameWithoutExtension(), [280, 541], null);
        }

        $this->logos($source, $out);

        $this->info('Images written to public/images.');

        return self::SUCCESS;
    }

    /**
     * @param  array<int>  $widths  Target widths; widths above the source width are skipped.
     * @param  array{int,int}|null  $ratio  Crop aspect ratio [w, h], or null for full frame.
     * @param  array{float,float}|null  $focus  Focal point for the crop.
     * @param  array<string>  $formats
     * @param  array{avif?:int, webp?:int, sharpen?:bool, budget_kb?:int, budget_max_width?:int}  $options  Per image overrides.
     *         budget_kb: variants up to budget_max_width are re-encoded at lower quality (never below
     *         QUALITY_FLOOR) until they fit, so detailed photos meet the asset budget without blurring the rest.
     */
    private function variants(string $path, string $base, array $widths, ?array $ratio, ?array $focus = null, array $formats = ['avif', 'webp'], array $options = []): void
    {
        $src = $this->load($path);
        if ($ratio) {
            $src = $this->crop($src, $ratio[0] / $ratio[1], $focus ?? [0.5, 0.5]);
        }

        $sw = imagesx($src);
        $sh = imagesy($src);

        // Never upscale. If the source is narrower than the largest requested width, add one variant
        // at the source's own width so large screens still get the most detail available.
        $targets = array_values(array_filter($widths, fn (int $w) => $w <= $sw));
        if (max($widths) > $sw) {
            $targets[] = $sw;
        }
        $targets = array_values(array_unique($targets));

        // Remove this group's previous variants first: a smaller replacement source must not leave
        // stale files from the old photo behind (srcset is built from the files that exist).
        foreach ($formats as $fmt) {
            foreach (glob("{$base}-[0-9]*.{$fmt}") ?: [] as $stale) {
                if (preg_match('/^'.preg_quote(basename($base), '/').'-\d+\.'.$fmt.'$/', basename($stale))) {
                    if (! @unlink($stale)) {
                        $this->warn("  Could not remove stale {$stale} (in use by a web server?). Delete it before deploying.");
                    }
                }
            }
        }

        foreach ($targets as $w) {
            $h = (int) round($sh * $w / $sw);
            $dst = imagecreatetruecolor($w, $h);
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $w, $h, $sw, $sh);
            if ($options['sharpen'] ?? false) {
                // Mild unsharp kernel to restore edge detail lost in downscaling.
                imageconvolution($dst, [[0, -1, 0], [-1, 12, -1], [0, -1, 0]], 8, 0);
            }

            foreach ($formats as $fmt) {
                $file = "{$base}-{$w}.{$fmt}";
                $quality = match ($fmt) {
                    'avif' => $options['avif'] ?? (int) $this->option('quality-avif'),
                    'webp' => $options['webp'] ?? (int) $this->option('quality-webp'),
                    default => 9,
                };
                $budget = isset($options['budget_kb']) && $w <= ($options['budget_max_width'] ?? PHP_INT_MAX) && $fmt !== 'png'
                    ? $options['budget_kb'] * 1024 : null;
                do {
                    match ($fmt) {
                        'avif' => imageavif($dst, $file, $quality, 6),
                        'webp' => imagewebp($dst, $file, $quality),
                        'png' => imagepng($dst, $file, 9),
                    };
                    clearstatcache(true, $file);
                    $over = $budget !== null && filesize($file) > $budget && $quality - 4 >= self::QUALITY_FLOOR[$fmt];
                    if ($over) {
                        $quality -= 4;
                    }
                } while ($over);
                $this->line(sprintf('  %-62s %4dx%-4d %6.1f KB  q%d', str_replace(public_path().DIRECTORY_SEPARATOR, '', $file), $w, $h, filesize($file) / 1024, $quality));
            }
        }
    }

    /**
     * Client logo lockups (white for dark backgrounds, blue for light ones). Lossless WebP keeps
     * the fine lines and transparency intact and is smaller than lossy for this artwork. The full
     * size master is copied as well and serves as the structured data logo.
     */
    private function logos(string $source, string $out): void
    {
        foreach (['white', 'blue'] as $tone) {
            $this->variants("{$source}/azzure-{$tone}.webp", "{$out}/azzure-{$tone}", [240, 480, 720], null, null, ['webp'], ['webp' => IMG_WEBP_LOSSLESS]);
            File::copy("{$source}/azzure-{$tone}.webp", "{$out}/azzure-{$tone}.webp");
        }
        $this->favicon("{$source}/azzure-blue.webp", "{$out}/azzure-icon");
    }

    /**
     * Square favicon and touch icon from the emblem at the left of the blue lockup, on white so it
     * stays visible on dark browser tabs and home screens.
     */
    private function favicon(string $path, string $base): void
    {
        $src = $this->load($path);
        // The emblem is the opaque run of columns before the first fully transparent gap.
        $h = imagesy($src);
        $left = null;
        $right = null;
        $top = $h;
        $bottom = 0;
        for ($x = 0; $x < imagesx($src); $x++) {
            $hit = false;
            for ($y = 0; $y < $h; $y++) {
                if (((imagecolorat($src, $x, $y) >> 24) & 0x7F) < 120) {
                    $hit = true;
                    $top = min($top, $y);
                    $bottom = max($bottom, $y);
                }
            }
            if ($hit) {
                $left ??= $x;
                $right = $x;
            } elseif ($left !== null) {
                break;
            }
        }
        if ($left === null) {
            throw new RuntimeException("No emblem found in {$path}");
        }

        // Centre the emblem on a padded white square (reading outside the source would add black edges).
        $ew = $right - $left + 1;
        $eh = $bottom - $top + 1;
        $size = (int) ceil(max($ew, $eh) * 1.16);
        $square = imagecreatetruecolor($size, $size);
        imagefill($square, 0, 0, imagecolorallocate($square, 255, 255, 255));
        imagealphablending($square, true);
        imagecopy($square, $src, intdiv($size - $ew, 2), intdiv($size - $eh, 2), $left, $top, $ew, $eh);
        foreach ([48, 180] as $w) {
            $dst = imagecreatetruecolor($w, $w);
            imagecopyresampled($dst, $square, 0, 0, 0, 0, $w, $w, $size, $size);
            imagepng($dst, "{$base}-{$w}.png", 9);
            $this->line(sprintf('  %-62s %4dx%-4d %6.1f KB', str_replace(public_path().DIRECTORY_SEPARATOR, '', "{$base}-{$w}.png"), $w, $w, filesize("{$base}-{$w}.png") / 1024));
        }
    }

    /** 1200x630 JPEG for Open Graph and Twitter cards (WebP is not read by every link preview service). */
    private function socialImage(string $path, string $file, array $focus): void
    {
        $src = $this->crop($this->load($path), 1200 / 630, $focus);
        $dst = imagecreatetruecolor(1200, 630);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, 1200, 630, imagesx($src), imagesy($src));
        imageinterlace($dst, true);
        imagejpeg($dst, $file, 82);
        $this->line(sprintf('  %-62s 1200x630  %6.1f KB', str_replace(public_path().DIRECTORY_SEPARATOR, '', $file), filesize($file) / 1024));
    }

    /** Crops to the target aspect ratio around a focal point. */
    private function crop(GdImage $img, float $aspect, array $focus): GdImage
    {
        $w = imagesx($img);
        $h = imagesy($img);
        if ($w / $h > $aspect) {
            $cw = (int) round($h * $aspect);
            $ch = $h;
        } else {
            $cw = $w;
            $ch = (int) round($w / $aspect);
        }
        $x = (int) max(0, min($w - $cw, round($w * $focus[0] - $cw / 2)));
        $y = (int) max(0, min($h - $ch, round($h * $focus[1] - $ch / 2)));

        return imagecrop($img, ['x' => $x, 'y' => $y, 'width' => $cw, 'height' => $ch]);
    }

    private function load(string $path): GdImage
    {
        $img = match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'png' => imagecreatefrompng($path),
            'jpg', 'jpeg' => imagecreatefromjpeg($path),
            'webp' => imagecreatefromwebp($path),
            default => false,
        };
        if (! $img) {
            throw new RuntimeException("Cannot read image: {$path}");
        }
        imagesavealpha($img, true);

        return $img;
    }
}
