<?php

namespace Database\Seeders;

use App\Models\Deal;
use App\Models\Ingredient;
use Illuminate\Database\Seeder;

class IngredientSeeder extends Seeder
{
    /**
     * Seed 8 evidence-graded clinical compounds and link them to vetted Deal products.
     */
    public function run(): void
    {
        $ingredients = [
            [
                'name' => 'Magnesium Bisglycinate',
                'slug' => 'magnesium-bisglycinate',
                'scientific_name' => 'Magnesium Bisglycinate Chelate (C4H8MgN2O4)',
                'category' => 'Minerals',
                'evidence_grade' => 'A',
                'human_studies_count' => 64,
                'primary_benefits' => [
                    'Improves sleep onset latency and deep slow-wave sleep efficiency',
                    'Supports GABAergic parasympathetic tone and evening cortisol regulation',
                    'Cofactor in over 300 enzymatic ATP and vascular tone reactions without osmotic laxative effects',
                ],
                'clinical_dosage' => '300–400 mg elemental Magnesium daily',
                'optimal_timing' => '45–60 minutes before sleep, with or without a light snack',
                'synergies' => 'Vitamin D3 (requires magnesium for hepatic 25-hydroxylation), Vitamin B6 (P5P), L-Theanine',
                'cautions_interactions' => 'May chelate oral tetracycline/fluoroquinolone antibiotics, levothyroxine, and bisphosphonates in the GI tract; separate administration by at least 2–4 hours. Consult a physician in severe renal insufficiency (eGFR < 30 mL/min).',
                'summary' => 'Elemental magnesium bound to two glycine amino acid molecules for superior dipeptide intestinal absorption and minimal gastrointestinal distress compared to poorly absorbed magnesium oxide.',
                'mechanism_of_action' => 'Absorbed intact via intestinal PEPT1 dipeptide transporters rather than competing solely for passive paracellular ion channels. Within the central nervous system, magnesium acts as a voltage-dependent physiological gatekeeper of NMDA glutamate receptors while potentiating inhibitory GABA-A receptor signaling, facilitating nocturnal thermoregulation via glycine co-delivery.',
                'is_featured' => true,
                'deal_keywords' => ['Magnesium', 'LMNT'],
            ],
            [
                'name' => 'Creatine Monohydrate',
                'slug' => 'creatine-monohydrate',
                'scientific_name' => 'N-(Aminoiminomethyl)-N-methylglycine Monohydrate',
                'category' => 'Amino Acids',
                'evidence_grade' => 'A',
                'human_studies_count' => 680,
                'primary_benefits' => [
                    'Preserves lean skeletal muscle mass and strength output across aging cohorts',
                    'Enhances working memory and cognitive resilience during sleep deprivation or high mental load',
                    'Accelerates intracellular phosphocreatine ATP regeneration during high-output intervals',
                ],
                'clinical_dosage' => '3–5 g micronized Creatine Monohydrate daily (5–10 g in sleep-deprivation cognitive protocols)',
                'optimal_timing' => 'Any consistent time daily; slight glycogen co-transport advantage post-exercise with a meal',
                'synergies' => 'Progressive resistance training, adequate daily hydration, dietary electrolytes',
                'cautions_interactions' => 'Benignly elevates serum creatinine (a breakdown byproduct of muscle creatine) without impairing actual glomerular filtration; request Cystatin-C blood testing for accurate kidney assessment. Avoid unverified raw powders lacking dicyandiamide impurity screening.',
                'summary' => 'The single most extensively studied ergogenic and cellular bioenergetic compound in human clinical nutrition, supporting both musculoskeletal longevity and cerebral phosphocreatine buffering.',
                'mechanism_of_action' => 'Saturates intramuscular and cerebral phosphocreatine (PCr) pools via SLC6A8 sodium-chloride-dependent creatine transporters. Creatine kinase rapidly donates the high-energy phosphate group from PCr to ADP to regenerate ATP during acute metabolic demand in type II muscle fibers and cortical neurons.',
                'is_featured' => true,
                'deal_keywords' => ['Creatine'],
            ],
            [
                'name' => 'Omega-3 Triglyceride EPA & DHA',
                'slug' => 'omega-3-triglyceride-epa-dha',
                'scientific_name' => 'Eicosapentaenoic Acid (20:5n-3) & Docosahexaenoic Acid (22:6n-3)',
                'category' => 'Omega Fatty Acids',
                'evidence_grade' => 'A',
                'human_studies_count' => 420,
                'primary_benefits' => [
                    'Lowers fasting serum triglycerides by 15–30% at clinical 2–4 g daily dosages',
                    'Raises red blood cell Omega-3 Index toward the cardioprotective 8–12% zone',
                    'Provides structural neuronal membrane fluidity and specialized pro-resolving mediators (resolvins/protectins)',
                ],
                'clinical_dosage' => '1,500–2,500 mg combined EPA + DHA daily in re-esterified triglyceride (rTG) form',
                'optimal_timing' => 'With a fat-containing meal to stimulate pancreatic lipase and bile salt emulsification',
                'synergies' => 'Mixed tocopherols / rosemary extract (prevents lipid peroxidation), CoQ10 Ubiquinol',
                'cautions_interactions' => 'High intakes (> 3 g/day EPA+DHA) may modestly prolong bleeding time when combined with warfarin, direct oral anticoagulants, or antiplatelet therapy; review with a physician prior to surgery or if taking blood thinners. Reject rancid ethyl-ester oils with TOTOX > 26.',
                'summary' => 'Long-chain marine polyunsaturated fatty acids essential for vascular endothelial health, inflammatory resolution, and retinal/cerebral membrane integrity—up to 70% more bioavailable in rTG form than cheap synthetic ethyl esters.',
                'mechanism_of_action' => 'Incorporates directly into phospholipid bilayers of cardiomyocytes, vascular endothelium, and synaptic membranes, displacing arachidonic acid and serving as precursors to Specialized Pro-Resolving Mediators (SPMs: resolvins, protectins, maresins) while downregulating hepatic VLDL triglyceride synthesis via PPAR-alpha activation.',
                'is_featured' => true,
                'deal_keywords' => ['Omega'],
            ],
            [
                'name' => 'Vitamin D3 + K2 (MK-7)',
                'slug' => 'vitamin-d3-k2-mk7',
                'scientific_name' => 'Cholecalciferol + All-Trans Menaquinone-7',
                'category' => 'Vitamins',
                'evidence_grade' => 'A',
                'human_studies_count' => 310,
                'primary_benefits' => [
                    'Restores serum 25(OH)D to optimal physiological sufficiency (40–60 ng/mL)',
                    'Activates osteocalcin and Matrix Gla Protein (MGP) to direct calcium into bone rather than vascular tissue',
                    'Modulates innate antimicrobial peptide (cathelicidin) immune defense',
                ],
                'clinical_dosage' => '2,000–5,000 IU (50–125 mcg) Vitamin D3 paired with 90–180 mcg all-trans K2 MK-7, titrated to blood 25(OH)D labs',
                'optimal_timing' => 'Morning or midday with your largest fat-containing meal (avoid late-night dosing if sensitive to melatonin suppression)',
                'synergies' => 'Magnesium Bisglycinate (mandatory cofactor for Vitamin D activation), dietary healthy fats',
                'cautions_interactions' => 'Vitamin K2 directly antagonizes coumarin anticoagulants (Warfarin/Coumadin) and is strictly contraindicated with Warfarin unless managed by an anticoagulation clinic. Monitor serum 25(OH)D and calcium after 12 weeks when supplementing >= 4,000 IU/day.',
                'summary' => 'A foundational fat-soluble secosteroid hormone precursor paired with long-half-life Menaquinone-7 to ensure increased intestinal calcium absorption is safely mineralized into skeletal bone.',
                'mechanism_of_action' => 'Cholecalciferol undergoes hepatic 25-hydroxylation and renal 1-alpha-hydroxylation into calcitriol (1,25(OH)2D), binding nuclear Vitamin D Receptors (VDR) across 2,000+ genes. Concurrently, all-trans MK-7 serves as an essential cofactor for gamma-glutamyl carboxylase, carboxylating osteocalcin in osteoblasts and Matrix Gla Protein in arterial smooth muscle.',
                'is_featured' => true,
                'deal_keywords' => ['Vitamin D3'],
            ],
            [
                'name' => 'Lactobacillus Rhamnosus GG',
                'slug' => 'lactobacillus-rhamnosus-gg',
                'scientific_name' => 'Lacticaseibacillus rhamnosus ATCC 53103 (LGG)',
                'category' => 'Microbiome',
                'evidence_grade' => 'A',
                'human_studies_count' => 250,
                'primary_benefits' => [
                    'Reduces antibiotic-associated gastrointestinal disruption in adult and pediatric RCTs',
                    'Reinforces intestinal tight-junction barrier integrity (occludin and zonula occludens-1)',
                    'Modulates mucosal secretory IgA and gut-associated lymphoid immune resilience',
                ],
                'clinical_dosage' => '10–20 Billion AFU / CFU daily in acid-resistant delayed-release encapsulation',
                'optimal_timing' => 'Morning on an empty stomach or immediately prior to a light meal; separate from oral antibiotics by 2–3 hours',
                'synergies' => 'Polyphenol prebiotics (punicalagins), soluble dietary fiber, fermented foods',
                'cautions_interactions' => 'Avoid live microbial probiotics in severely immunocompromised patients, central venous catheterized ICU patients, or acute severe pancreatitis without specialist medical clearance.',
                'summary' => 'One of the world’s most thoroughly characterized human probiotic strains, expressing specialized SpaCBA pili that adhere transiently to colonic mucus to reinforce gut barrier function.',
                'mechanism_of_action' => 'Survives bile salt exposure and adheres to intestinal mucin via SpaCBA pilus adhesins, secreting soluble proteins p40 and p75 that transactivate epidermal growth factor receptor (EGFR) pathways in colonocytes to prevent cytokine-induced tight-junction apoptosis.',
                'is_featured' => true,
                'deal_keywords' => ['Seed'],
            ],
            [
                'name' => 'CoQ10 Ubiquinol',
                'slug' => 'coq10-ubiquinol',
                'scientific_name' => 'Reduced Coenzyme Q10 (2,3-Dimethoxy-5-methyl-6-decaprenyl-1,4-benzoquinol)',
                'category' => 'Longevity Compounds',
                'evidence_grade' => 'A',
                'human_studies_count' => 145,
                'primary_benefits' => [
                    'Supports myocardial mitochondrial bioenergetics and endothelial nitric oxide availability',
                    'Replenishes endogenous CoQ10 depleted by HMG-CoA reductase (statin) therapy and chronological aging',
                    'Protects circulating LDL particles from oxidative lipid peroxidation',
                ],
                'clinical_dosage' => '100–200 mg reduced Ubiquinol daily in lipid-solubilized softgels',
                'optimal_timing' => 'Morning or midday alongside a meal containing olive oil, avocado, or whole eggs',
                'synergies' => 'Omega-3 EPA/DHA, Selenium, L-Carnitine',
                'cautions_interactions' => 'May slightly reduce Warfarin INR responsiveness due to structural similarity to menaquinones, and may modestly lower blood pressure when stacked with antihypertensives; monitor clinically.',
                'summary' => 'The active, electron-rich reduced form of Coenzyme Q10 critical for Complex I–III electron transport chain ATP generation in high-mitochondria organs like the heart and brain.',
                'mechanism_of_action' => 'Shuttles electrons from Mitochondrial Complexes I and II to Complex III within the inner mitochondrial membrane while functioning as the only endogenously synthesized lipid-soluble antioxidant capable of regenerating alpha-tocopherol from tocopheroxyl radicals.',
                'is_featured' => true,
                'deal_keywords' => ['Omega'],
            ],
            [
                'name' => 'Nicotinamide Riboside (NR)',
                'slug' => 'nicotinamide-riboside',
                'scientific_name' => 'Nicotinamide Riboside Chloride (C11H15N2O5Cl)',
                'category' => 'Longevity Compounds',
                'evidence_grade' => 'B',
                'human_studies_count' => 38,
                'primary_benefits' => [
                    'Dose-dependently elevates whole-blood and PBMC NAD+ concentrations by 40–80% in human RCTs',
                    'Supports sirtuin (SIRT1/SIRT3) and PARP DNA-repair enzymatic cofactor availability without niacin flushing',
                    'Investigated for neuroprotective bioenergetics and hepatic lipid metabolism in aging adults',
                ],
                'clinical_dosage' => '300–500 mg Nicotinamide Riboside Chloride once daily',
                'optimal_timing' => 'Morning with breakfast to align with circadian NAMPT / NAD+ oscillation',
                'synergies' => 'Zone-2 aerobic training (upregulates endogenous NAMPT), Trimethylglycine (TMG methyl donor support at high doses)',
                'cautions_interactions' => 'Well tolerated up to 1,000 mg/day in GRAS safety trials; long-term multi-year clinical outcome trials remain ongoing. Individuals with active malignancy should consult an oncologist before taking high-dose NAD+ precursors.',
                'summary' => 'A specialized pyridine-nucleoside Vitamin B3 precursor that enters cells via equilibrative nucleoside transporters and bypasses the rate-limiting NAMPT salvage bottleneck without activating GPR109A skin-flush receptors.',
                'mechanism_of_action' => 'Phosphorylated intracellularly by nicotinamide riboside kinases (NRK1/NRK2) directly into nicotinamide mononucleotide (NMN) and subsequently converted by NMNAT enzymes into NAD+, fueling mitochondrial oxidative phosphorylation and sirtuin deacetylases.',
                'is_featured' => false,
                'deal_keywords' => ['Niagen'],
            ],
            [
                'name' => 'L-Theanine',
                'slug' => 'l-theanine',
                'scientific_name' => 'N-Ethyl-L-glutamine (Camellia sinensis Amino Acid)',
                'category' => 'Adaptogens',
                'evidence_grade' => 'B',
                'human_studies_count' => 52,
                'primary_benefits' => [
                    'Promotes relaxed 8–13 Hz alpha-wave cortical activity within 40 minutes without daytime sedation',
                    'Smooths caffeine-induced vasoconstriction, jitteriness, and blood-pressure spikes when paired in a 2:1 ratio',
                    'Improves subjective sleep quality scores in high-stress occupational cohorts',
                ],
                'clinical_dosage' => '100–200 mg pure L-isomer (Suntheanine or verified L-Theanine)',
                'optimal_timing' => 'Morning alongside coffee (200 mg Theanine : 100 mg Caffeine) for calm focus, or 60 minutes pre-bed for evening wind-down',
                'synergies' => 'Moderate morning caffeine (focus stack), Magnesium Bisglycinate (evening sleep stack)',
                'cautions_interactions' => 'May gently potentiate blood-pressure-lowering medications or CNS sedatives; avoid racemic D,L-theanine synthetic mixtures which exhibit lower intestinal absorption than pure L-theanine.',
                'summary' => 'A non-proteinogenic amino acid naturally concentrated in shade-grown green tea leaves that crosses the blood-brain barrier via the leucine-preferring L-system transporter.',
                'mechanism_of_action' => 'Acts as a low-affinity competitive antagonist at AMPA and kainate excitatory glutamate receptors while modestly elevating striatal and hippocampal GABA, dopamine, and serotonin tone, shifting cortical EEG spectral power toward calm wakeful alpha frequencies.',
                'is_featured' => false,
                'deal_keywords' => ['Magnesium'],
            ],
        ];

        $allDeals = Deal::all();

        foreach ($ingredients as $item) {
            $keywords = $item['deal_keywords'] ?? [];
            unset($item['deal_keywords']);

            $ingredient = Ingredient::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );

            if (! empty($keywords) && $allDeals->isNotEmpty()) {
                $matchedDealIds = $allDeals->filter(function (Deal $deal) use ($keywords): bool {
                    foreach ($keywords as $kw) {
                        if (stripos($deal->title, $kw) !== false || stripos((string) $deal->brand_name, $kw) !== false) {
                            return true;
                        }
                    }

                    return false;
                })->pluck('id')->all();

                $ingredient->deals()->sync($matchedDealIds);
            }
        }
    }
}
