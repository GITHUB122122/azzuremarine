{{--
    Terms and Conditions: original text from
    https://www.azzuremarine.com/termsandconditions.html
    Edits are limited to obvious typing errors, punctuation and hyphenation.
    Clause cross references ("clause 9", "Condition 7") are kept as published
    and need client or legal confirmation (see README).
--}}
@php
    $email = config('site.contact.email');
    $sections = [
        'agreement' => 'Agreement',
        'performance' => 'Performance & Obligations',
        'gdpr' => 'GDPR Requirements',
        'fees' => 'Fees',
        'expenses' => 'Expenses and Disbursements',
        'force-majeure' => 'Force Majeure and Delays',
        'reports' => 'Reports',
        'liability' => 'Liability',
        'consequential-loss' => 'Consequential Loss Exclusion',
        'indemnity' => 'Indemnity',
        'insurance' => 'Insurance',
        'client-agreement' => 'Client’s Agreement and Acknowledgement',
        'law' => 'Applicable Laws and Jurisdiction',
    ];
@endphp
<x-layouts.app
    title="Terms and Conditions | Azzure Marine Associates"
    description="Terms and conditions of business for marine consultancy, survey and related services provided by Azzure Marine Associates."
    :structured-data="$structuredData">

    <x-page-header eyebrow="Legal" title="Terms and Conditions" lead="Terms and conditions of business of Azzure Marine Associates." :breadcrumbs="$breadcrumbs" />

    <section class="section">
        <div class="container split split--terms">
            <nav class="split__aside toc" aria-labelledby="toc-title">
                <h2 class="toc__title" id="toc-title">On this page</h2>
                <ol>
                    @foreach ($sections as $anchor => $label)
                        <li><a href="#{{ $anchor }}">{{ $label }}</a></li>
                    @endforeach
                </ol>
            </nav>

            <article class="split__main prose prose--legal">
                <h2 id="agreement">Agreement</h2>
                <p>These terms and conditions of business constitute the entire agreement between Azzure Marine Associates (hereinafter referred to as “the Company”) performing services as Marine Consultants / Service Providers, which expression includes acting as P&amp;I Correspondents, Cargo / Bunker Surveyors, Marine Warranty Surveyors, Adjustors, Assessors, Settling Agents and any services of a similar or related nature (hereinafter referred to as “Services”), and person(s) or bodies from whom instructions to act have originated (hereinafter referred to as “the Client”).</p>
                <p>These Terms and Conditions of business will be deemed unequivocally accepted in full by the Client in the absence of any written notification to the contrary by the Client before the Company commences its Services. If a court shall determine that any one or more of the provisions hereof are unenforceable for any reason, such provisions shall be deemed to be severed from the remainder of these conditions and such remaining provisions shall continue to stand and be enforceable.</p>

                <h2 id="performance">Performance &amp; Obligations</h2>
                <p>The Company shall be entitled to perform any of its obligations herein by itself or by any parent, subsidiary or associated companies or by independent subcontractor, but the Company shall remain responsible for the carrying out of such obligations and shall be liable for the actions of the parties employed by the Company in accordance with these terms and conditions of business. Where the Company procures the provision of certain services solely in the capacity as an agent for the Client, the Company shall act solely on behalf of the Client in arranging a contract for services, which contract shall then apply directly between the Client and the third party contractor.</p>

                <h2 id="gdpr">GDPR Requirements</h2>
                <p>EU General Data Protection Regulation (“GDPR”).</p>
                <p>The Client agrees that it shall comply with its responsibilities under GDPR as a Data Controller and shall indemnify and hold harmless the Company for any breach by the Client of GDPR.</p>
                <p>The Company shall, for any services which require the transfer of personal data to the Company, comply with the following:</p>
                <ul>
                    <li>Not use a subprocessor without the prior written authorisation of the Client as the Data Controller</li>
                    <li>Cooperate with supervisory Data Protection Agencies</li>
                    <li>Ensure the security of data processed</li>
                    <li>Keep records of data processing activities</li>
                    <li>Notify any personal data breaches to the Data Controller</li>
                    <li>Employ a data protection officer and appoint (in writing) a representative within the EU if needed</li>
                </ul>
                @if ($email)
                    <p>Any issues with the above processing can be reported to the Company at <a href="mailto:{{ $email }}">{{ $email }}</a>.</p>
                @else
                    <p>Any issues with the above processing can be reported to the Company by telephone on <a href="{{ config('site.contact.phone.href') }}">{{ config('site.contact.phone.display') }}</a>.</p>
                @endif

                <h2 id="fees">Fees</h2>
                <p>Any Services provided by the Company, whether completed or interrupted for any cause whatsoever, shall involve the payment of fees by the Clients to the Company upon receipt of the invoice from the Company, together with the reimbursement of expenses incurred as provided below. Unless otherwise agreed, fees charged will be in accordance with the Company’s current attendance fees, details of which will be made available on request. Where lump sum prices are agreed, any additional work required will be agreed prior to the commencement of the Company’s attendance. Normal working hours are based on an eight hour day, five day week.</p>
                <p>Hours in excess of eight hours per day or spent at weekends or public holidays will be overtime hours and may be charged by the Company as such. Time for which the Company shall be entitled to charge includes travel and transportation time, waiting time, mobilization and demobilization time as well as time spent working on reporting. Payment of the price or fees and expenses shall be made within thirty days from the date of invoicing. Failing such payment, interest at the rate of 2% per month will be chargeable on the outstanding balance until such time as it is paid in full.</p>

                <h2 id="expenses">Expenses and Disbursements</h2>
                <p>Travelling and transportation expenses will be charged at cost. Accommodation and messing expenses will be charged at cost. If accommodation and messing is provided by the Client, this is to be of an acceptable standard. All other expenses will be charged at cost plus 10%.</p>

                <h2 id="force-majeure">Force Majeure and Delays</h2>
                <p>In case the Company is hindered or prevented by an event of force majeure, whether or not foreseeable, from carrying out the agreed Services or providing the agreed Services within the agreed time, the Company shall be allowed such extra time as is necessary to complete the Services from the time that the event of force majeure. In the event that force majeure continues for a period of thirty days, either party shall be entitled to terminate this agreement by giving seven days written notice to the other party. The Company shall continue to be entitled to be paid by the Client all fees and costs incurred up to the date of termination.</p>

                <h2 id="reports">Reports</h2>
                <p>All reports, statements, attestations and certificates or information and advice are given in good faith but without warranty as to the accuracy of that information or advice supplied.</p>

                <h2 id="liability">Liability</h2>
                <p>The Company, its servants or agents shall not be held liable for any damages, loss, claims or expenses direct or indirect of whatsoever nature howsoever arising out of or in connection with any work carried out or Service provided, whether in tort or in contract, due to any act, omission or error of whatever nature, whether or not negligent and howsoever caused. Furthermore, any warranties to the extent that these have not been expressly set out in these Terms and Conditions are specifically disclaimed.</p>
                <p>Nevertheless, if the Client suffers loss, damage or expense which is proved to be due to wilful default on the part of the Company, its servants or agents, or subcontractors, which is committed with the intent to cause the same or recklessly and with knowledge that loss, damage, delay or expense would probably result, the Company may pay compensation to such person for his proved loss subject to clause 9 below and subject to the following limitation.</p>
                <p>By reason of the disproportionate nature of the potential losses when measured against fees payable by the Client to the Company, it is hereby agreed that the liability of the Company to the Client or to any third party associated in any way with the Client arising out of or connected to the Services being undertaken by the Company for the Client shall be restricted to an aggregate sum in respect of all and/or any such cases arising during or from the said Services equal to a total of five times the amount of the fees payable to the Company by the Client for the particular service during which such claim arose or a maximum of USD 75,000, whichever is the lesser. Any such claim must be made in writing within three months from the date the contractual work was terminated or should have been terminated, failing which no claim shall lie against the Company.</p>

                <h2 id="consequential-loss">Consequential Loss Exclusion</h2>
                <p>Notwithstanding any of the contents of these Terms and Conditions of Business, neither the Company nor the Client shall be liable to each other for any loss of profit, loss of revenue, loss of contract, loss of business or any other consequential or indirect losses, howsoever arising, even if due to the negligence or default of the Company or the Client, or within the prior knowledge of the Company or the Client.</p>

                <h2 id="indemnity">Indemnity</h2>
                <p>The Client hereby accepts liability for and indemnifies the Company against any and all claims, losses, damages, costs or liabilities of any sort in respect of or arising out of death, sickness or injury to any employee, officers or agent of any member of the Client or by any of their respective servants, officers or agents regardless of cause, including the sole or contributory negligence of any one or more of any member of the Company or any of their respective servants, agents or employees.</p>
                <p>Further, the Client shall pay compensation and indemnify the Company against any and all claims, losses, damages, costs or liabilities of any sort in respect of or arising out of death, sickness or injury to any employee, officer or agent of the Company, any company and/or individual associated with or subcontracted to the Company and the Client, and shall pay compensation and indemnify the Company for damage to or loss of any property or equipment owned by the Company, leased by the Company or belonging to third parties and used by any member of the Company or any subcontractor of the Company for the purpose of performance of the contract between the Company and the Client.</p>

                <h2 id="insurance">Insurance</h2>
                <p>The Company carries professional insurance and workmen’s compensation and accident insurance in compliance with the Labour law and local requirements. In any event, the liability of the Company, its servants and agents to pay compensation for losses, damages, costs, injuries or liabilities of any sort, howsoever caused, shall in all cases be limited to the amounts covered by the said insurances and payable by the insurers by way of indemnity of the Company. Copies of these insurances are available for inspection at the Company’s offices.</p>

                <h2 id="client-agreement">Client’s Agreement and Acknowledgement</h2>
                <p>The Client agrees and acknowledges:</p>
                <ul>
                    <li>to provide instructions to the Company, and sufficient information, in due time to enable the required Services to be performed effectively, and to provide necessary access for the Company’s representative to goods, premises, installations and transport;</li>
                    <li>to provide any special instrument necessary for the performance of the required services;</li>
                    <li>to take all necessary measures for the safety and security of working conditions, sites and installations during the performance of services, and not to rely in this respect on the Company’s advice whether required or not;</li>
                    <li>to take all necessary steps to eliminate or remedy obstruction to or interruptions in the performance of the required Services;</li>
                    <li>to inform the Company in advance of any known hazards or damages, actual or potential, associated with any order or samples or testing, including presence or risk of radiation, toxic or noxious or explosive elements or materials, environmental pollution or poisons;</li>
                    <li>that the Company does not, either by entering into a contract or by performing Services, assume, abridge, abrogate or undertake to discharge any duty of the Client to any other person;</li>
                    <li>to guarantee, hold harmless and indemnify the Company and its officers, employees, agents or subcontractors against all claims made by any third party for loss, damage or expense of whatsoever nature, including legal expenses and howsoever arising, relating to the performance, purported performance or nonperformance of any services to the extent that the aggregate of any such claims relating to any one service exceed the limit mentioned in Condition “7” above.</li>
                </ul>

                <h2 id="law">Applicable Laws and Jurisdiction</h2>
                <p>These conditions and any contract between the Client and the Company shall be governed by the laws in force at the material time in the country of the appointed office of the Company by the Client, and any claim against the Company shall be subject to the nonexclusive jurisdiction of the courts of that country.</p>
            </article>
        </div>
    </section>
</x-layouts.app>
