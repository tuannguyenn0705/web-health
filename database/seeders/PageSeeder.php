<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Seed mandatory FTC, FDA, medical review, privacy, and editorial trust pages.
     */
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'about-us',
                'title' => 'About Vitalis Journal & Our Editorial Independence',
                'meta_title' => 'About Vitalis Journal - Evidence-Based Health & Editorial Standards',
                'meta_description' => 'Learn how Vitalis Journal evaluates clinical human trials, audits third-party supplement Certificates of Analysis, and maintains strict editorial separation.',
                'is_active' => true,
                'content' => '
                    <p class="lead"><strong>Vitalis Journal</strong> is an independent clinical health, nutrition, and preventive longevity publication dedicated to translating peer-reviewed human research into clear, actionable daily protocols.</p>
                    <h2>Why We Built Vitalis Journal</h2>
                    <p>Modern wellness publishing suffers from two extremes: dense biomedical literature locked behind academic jargon, and unverified consumer marketing that exaggerates preliminary rodent or in-vitro findings. Vitalis Journal bridges that gap by grading every health claim against randomized controlled human trials (RCTs) and auditing every recommended wellness product against independent laboratory testing.</p>
                    <h2>Our Four Institutional Commitments</h2>
                    <ul>
                        <li><strong>Human-First Evidence Grading:</strong> Every clinical guide and ingredient profile carries an explicit Evidence Grade (Grade A, B, or C) based on sample size, replication, and effect magnitude in human trials.</li>
                        <li><strong>Mandatory Board Review:</strong> Articles covering nutrition, supplementation, biomarkers, or physiological protocols are reviewed for clinical accuracy by credentialed physicians (MD/DO), registered dietitians (RD), clinical pharmacists (PharmD), or PhD researchers.</li>
                        <li><strong>Independent Lab & COA Verification:</strong> We prioritize formulations carrying USP Verified, NSF Certified for Sport, IFOS 5-Star, or batch-specific ISO-17025 Certificates of Analysis screening for heavy metals, oxidation, and label potency.</li>
                        <li><strong>Strict Commercial Firewall:</strong> Affiliate partnerships never dictate our clinical conclusions, Purity Scores, or Evidence Grades. Our research desk evaluates formulations prior to any commercial review.</li>
                    </ul>
                    <h2>Corrections & Editorial Contact</h2>
                    <p>Clinical science evolves continuously. When landmark meta-analyses or safety advisories are published, our editorial board updates affected protocols and logs the medical review date transparently. To report a citation update or reach our editors, write to <a href="mailto:editorial@vitalisjournal.org">editorial@vitalisjournal.org</a>.</p>
                ',
            ],
            [
                'slug' => 'medical-review-board',
                'title' => 'Medical Review Board & Clinical Testing Methodology',
                'meta_title' => 'Medical Review Board & Lab Methodology - Vitalis Journal',
                'meta_description' => 'Meet the physicians, clinical pharmacists, registered dietitians, and PhD researchers who audit Vitalis Journal articles, Evidence Grades, and Product Purity Scores.',
                'is_active' => true,
                'content' => '
                    <p class="lead">Every clinical guide, nutrient monograph, and lab-verified product evaluation on <strong>Vitalis Journal</strong> undergoes structured peer audit by our multidisciplinary Medical Review Board.</p>
                    <h2>Clinical Advisory & Review Panel</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Reviewer</th>
                                <th>Credentials & Specialty</th>
                                <th>Primary Review Scope</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Dr. Clara Sterling, MD, MPH</strong></td>
                                <td>Board-Certified Internal Medicine & Preventive Longevity</td>
                                <td>Cardiometabolic biomarkers, lipidology, Zone-2 & VO2 max protocols</td>
                            </tr>
                            <tr>
                                <td><strong>Dr. Marcus Vance, PhD</strong></td>
                                <td>Clinical Neurobiology & Circadian Sleep Physiology</td>
                                <td>Sleep architecture, chronobiology, L-theanine & magnesium pharmacology</td>
                            </tr>
                            <tr>
                                <td><strong>Elena Rostova, MS, RD, CSSD</strong></td>
                                <td>Registered Dietitian & Board-Certified Specialist in Sports Dietetics</td>
                                <td>Protein synthesis kinetics, hydration osmolarity, gut microbiome nutrition</td>
                            </tr>
                            <tr>
                                <td><strong>Dr. Julian Mercer, PharmD</strong></td>
                                <td>Clinical Pharmacology & Nutraceutical Toxicology</td>
                                <td>Nutrient-drug interactions, chelate bioavailability, COA heavy-metal audits</td>
                            </tr>
                        </tbody>
                    </table>
                    <h2>How Evidence Grades (A / B / C) Are Assigned</h2>
                    <ul>
                        <li><strong>Grade A (Strong Human RCTs):</strong> Supported by multiple double-blind, placebo-controlled human trials or systematic meta-analyses demonstrating reproducible physiological outcomes at defined dosages.</li>
                        <li><strong>Grade B (Moderate Clinical Evidence):</strong> Supported by at least one well-designed human randomized trial or consistent cohort studies, with additional larger trials warranted to refine long-term dosing.</li>
                        <li><strong>Grade C (Emerging Mechanistic Research):</strong> Supported by pilot human biomarker studies, observational cohorts, or strong cellular pharmacology where definitive clinical endpoints remain under investigation.</li>
                    </ul>
                    <h2>How Product Purity Scores (0–10) Are Calculated</h2>
                    <p>Our commerce research desk evaluates supplements and health devices across four weighted criteria: <strong>Third-Party Certification & Heavy Metal Testing (35%)</strong>, <strong>Clinically Matched Dosage & Bioavailable Form (30%)</strong>, <strong>Excipient & Oxidation Cleanliness (20%)</strong>, and <strong>Price-per-Effective-Serving Value (15%)</strong>.</p>
                ',
            ],
            [
                'slug' => 'affiliate-disclosure',
                'title' => 'FTC Affiliate & Commercial Transparency Disclosure',
                'meta_title' => 'FTC Affiliate Disclosure - Vitalis Journal',
                'meta_description' => 'Full commercial transparency disclosure explaining how Vitalis Journal earns reader-supported referral commissions in compliance with U.S. FTC guidelines.',
                'is_active' => true,
                'content' => '
                    <p class="lead">Reader trust is foundational to <strong>Vitalis Journal</strong>. In accordance with U.S. Federal Trade Commission (FTC) 16 CFR Part 255 guidelines on endorsements and commercial relationships, this page explains how partner links and promo codes operate across our platform.</p>
                    <h2>How Reader-Supported Referral Links Work</h2>
                    <p>When you click a "Claim Verified Offer" link or apply a partner promo code featured in our Verified Deals directory, product reviews, or interactive tools, Vitalis Journal may earn a referral commission from the manufacturer or authorized retailer.</p>
                    <ul>
                        <li><strong>Zero Additional Cost to Readers:</strong> Clicking a partner link never increases the retail price you pay. Where negotiated, our partner codes reduce your cost per serving or unlock multi-bottle savings.</li>
                        <li><strong>Uncompromised Clinical Verdicts:</strong> Brands cannot pay to alter an Evidence Grade, inflate a Purity Score, or bypass heavy-metal and clinical dosage scrutiny. We routinely advise behavioral, zero-cost interventions ahead of supplementation.</li>
                    </ul>
                    <h2>Why We Rely on Vetted Commerce Instead of Intrusive Ad Networks</h2>
                    <p>Funding medical review stipends, maintaining free biomarker calculators, and auditing Certificates of Analysis requires sustained operational capital. Direct reader-supported referrals allow Vitalis Journal to remain free of paywalls and disruptive programmatic ad banners.</p>
                    <p>Questions regarding commercial disclosures may be directed to <a href="mailto:editorial@vitalisjournal.org">editorial@vitalisjournal.org</a>.</p>
                ',
            ],
            [
                'slug' => 'medical-disclaimer',
                'title' => 'Medical & FDA Dietary Supplement Disclaimer',
                'meta_title' => 'Medical & FDA Supplement Disclaimer - Vitalis Journal',
                'meta_description' => 'Important medical advice disclaimer and U.S. Food and Drug Administration (FDA) DSHEA statutory notice for all Vitalis Journal content and tools.',
                'is_active' => true,
                'content' => '
                    <p class="lead">All articles, ingredient monographs, interactive calculators, daily routine timelines, and product evaluations published on <strong>Vitalis Journal</strong> are provided strictly for informational and educational purposes.</p>
                    <h2>1. Not Professional Medical Advice or Diagnosis</h2>
                    <p>Nothing on Vitalis Journal constitutes personal medical advice, clinical diagnosis, prescription guidance, or treatment, nor does use of this site establish a physician-patient or dietitian-client relationship. Physiological needs vary substantially based on lab values, renal and hepatic function, genetics, pregnancy status, and concurrent medications.</p>
                    <p>Always consult a licensed physician, pharmacist, or qualified healthcare practitioner before initiating any dietary supplement, fasting window, macronutrient shift, or exercise protocol—particularly if you take prescription anticoagulants, antihypertensives, thyroid hormone, or glucose-lowering medications.</p>
                    <h2>2. FDA Dietary Supplement Statutory Notice (DSHEA)</h2>
                    <p><strong>Statements regarding dietary supplements on Vitalis Journal have not been evaluated by the U.S. Food and Drug Administration (FDA). Products featured, reviewed, or linked on this website are not intended to diagnose, treat, cure, or prevent any disease.</strong></p>
                    <h2>3. Interactive Calculators & Routine Builder Limitations</h2>
                    <p>Our TDEE/protein, sleep cycle, hydration/electrolyte, waist-to-height ratio, and routine builder tools provide generalized population estimates derived from published physiological equations (such as Mifflin-St Jeor). They are educational wellness estimators, not diagnostic medical devices. In the event of a medical emergency, call 911 or your local emergency medical service immediately.</p>
                ',
            ],
            [
                'slug' => 'privacy-policy',
                'title' => 'Privacy Policy (GDPR / CCPA)',
                'meta_title' => 'Privacy Policy - Vitalis Journal',
                'meta_description' => 'How Vitalis Journal handles reader privacy, client-side health calculator inputs, cookies, and GDPR/CCPA data rights.',
                'is_active' => true,
                'content' => '
                    <p class="lead"><strong>Vitalis Journal</strong> respects the sensitivity of health and wellness research. This Privacy Policy details what data we collect, how calculator inputs are processed, and your rights under GDPR and CCPA.</p>
                    <h2>1. Interactive Health Calculator Privacy (Zero Server Storage)</h2>
                    <p>Inputs entered into our interactive biomarker calculators and Daily Routine Builder (such as weight, height, waist circumference, sleep schedule, or wellness goals) are computed locally in your browser session. We do not store, profile, or sell personal biometric calculator entries.</p>
                    <h2>2. Information Voluntarily Provided</h2>
                    <ul>
                        <li><strong>Newsletter Subscriptions:</strong> When you join the Weekly Longevity & Clinical Research Digest, we store your email address solely to deliver our editorial briefing. Every email includes a one-click unsubscribe link.</li>
                        <li><strong>Editorial Correspondence:</strong> If you email our team, we retain your message only as needed to respond to your inquiry.</li>
                    </ul>
                    <h2>3. Analytics & Affiliate Attribution Cookies</h2>
                    <p>We use privacy-conscious traffic analytics (when configured) to understand aggregate article readership. When you click an outbound partner offer (`/deals/{id}/go`), the destination merchant may set a standard referral attribution cookie to apply your discount code and credit the referral.</p>
                    <h2>4. Your Rights Under GDPR & CCPA</h2>
                    <p>You may request access to, correction of, or permanent deletion of your subscriber email record at any time by contacting <a href="mailto:editorial@vitalisjournal.org">editorial@vitalisjournal.org</a>. We never sell personal data to third-party brokers.</p>
                ',
            ],
            [
                'slug' => 'terms-of-service',
                'title' => 'Terms of Service',
                'meta_title' => 'Terms of Service - Vitalis Journal',
                'meta_description' => 'Terms and conditions governing access to Vitalis Journal editorial articles, interactive wellness calculators, and third-party product offers.',
                'is_active' => true,
                'content' => '
                    <p class="lead">By accessing or using <strong>Vitalis Journal</strong> (`vitalisjournal.org`), you agree to be bound by these Terms of Service and our Medical & FDA Disclaimer.</p>
                    <h2>1. Educational License & Intellectual Property</h2>
                    <p>All original monographs, clinical syntheses, interactive tool logic, and editorial photography on Vitalis Journal are protected by copyright. You may cite brief excerpts for non-commercial educational discussion provided clear attribution and a canonical link back to Vitalis Journal are included.</p>
                    <h2>2. Third-Party Merchants & Supplement Formulations</h2>
                    <p>Manufacturers periodically update supplement labels, capsule counts, excipients, and promotional pricing. While our commerce desk audits offers regularly, always verify the current Supplement Facts panel, allergen statement, and terms of sale directly on the manufacturer’s website prior to purchase.</p>
                    <h2>3. Limitation of Liability</h2>
                    <p>Vitalis Journal and its contributors shall not be liable for any direct or indirect damages arising from reliance on educational content, calculator estimates, or third-party wellness products.</p>
                    <h2>4. Governing Law & Editorial Office</h2>
                    <p>These Terms are governed by the laws of the State of New York, United States. Correspondence may be sent to Vitalis Journal, 750 Lexington Ave, Suite 900, New York, NY 10022, United States.</p>
                ',
            ],
            [
                'slug' => 'contact',
                'title' => 'Contact Editorial & Partnerships Desk',
                'meta_title' => 'Contact Us - Vitalis Journal',
                'meta_description' => 'Contact the Vitalis Journal editorial board, submit third-party Certificates of Analysis (COA) for product review, or inquire about verified wellness partnerships.',
                'is_active' => true,
                'content' => '
                    <p class="lead">We welcome inquiries from readers, clinical researchers, and wellness brands prepared to share full third-party laboratory documentation.</p>
                    <h2>Editorial & Research Desk</h2>
                    <ul>
                        <li><strong>Email:</strong> <a href="mailto:editorial@vitalisjournal.org">editorial@vitalisjournal.org</a></li>
                        <li><strong>Response Window:</strong> Within 1–2 business days for clinical citations, corrections, and partnership inquiries.</li>
                    </ul>
                    <h2>U.S. Editorial Address</h2>
                    <p><strong>Vitalis Journal</strong><br>
                    750 Lexington Ave, Suite 900<br>
                    New York, NY 10022<br>
                    United States</p>
                    <h2>Submitting a Product for Lab-Verified Review</h2>
                    <p>To be considered for our <a href="/deals">Lab-Verified Wellness Deals</a> directory, manufacturers must provide:</p>
                    <ul>
                        <li>Complete Supplement Facts panel disclosing individual active compound weights (no undisclosed proprietary blends).</li>
                        <li>Recent batch-specific ISO-17025 Certificate of Analysis (COA) covering identity, potency, heavy metals (lead, arsenic, cadmium, mercury), and microbial testing, or active USP / NSF / IFOS certification.</li>
                    </ul>
                ',
            ],
        ];

        foreach ($pages as $pageData) {
            Page::updateOrCreate(
                ['slug' => $pageData['slug']],
                $pageData
            );
        }
    }
}
