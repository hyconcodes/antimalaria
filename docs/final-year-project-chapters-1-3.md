# Design and Implementation of a Rule-Based System for Antimalarial Drug Resistance Assessment

> **Drafting note:** This is an original academic draft based on the implemented Antimalaria Research application and the chapter organization of the supplied sample. The supplied PDF contains in-text citations but not the bibliography pages listed in its table of contents. References that could be verified have been reconstructed below, and additional authoritative references have been included. Confirm the department's formatting, citation, word-count, and submission requirements with the supervisor before submission.
>
> **Scientific-use note:** The application is a research and demonstration tool for selected parasite-marker calls. Its outputs are not a clinical diagnosis, a validated drug-resistance classification, a prediction of treatment response, or a treatment recommendation.

## CHAPTER ONE

# INTRODUCTION

## 1.1 Background of the Study

Malaria is a parasitic disease transmitted mainly through the bites of infected female *Anopheles* mosquitoes. Several *Plasmodium* species cause human malaria, and *Plasmodium falciparum* is associated with a substantial proportion of severe malaria and malaria-related mortality. Prevention, timely diagnosis, effective treatment, and surveillance are therefore important parts of malaria control. The World Health Organization (WHO) reports that malaria remains a major global health concern and that antimalarial drug resistance threatens progress in prevention and treatment (WHO, 2025).

Antimalarial drug resistance describes a reduction in a parasite's susceptibility to a medicine. Resistance may arise and spread through complex interactions among parasite genetics, drug exposure, treatment practices, transmission, and local epidemiology. It is not established by one observation alone. Clinical treatment outcomes, laboratory susceptibility measurements, and parasite genetic markers provide different kinds of evidence and should not be treated as interchangeable.

Molecular surveillance examines parasite genetic variation that has been associated with altered drug susceptibility or treatment outcomes. It can help researchers observe the distribution of selected markers across samples, locations, and periods. For example, WHO's compendium describes *Plasmodium falciparum* chloroquine resistance as primarily associated with changes in *Pfcrt*. The K76T substitution is described as necessary but not sufficient for chloroquine resistance. The compendium also describes the PfCRT codons 72–76 haplotypes, including CVIET and SVMNT, and explains that evidence strength differs among markers. PfMDR1 N86Y is described as modulatory rather than independently determinative (WHO, n.d.).

These qualifications matter when software presents molecular observations. A system that reports a marker call should make clear what rule was applied, what evidence supports it, and what the result cannot establish. An exact match to a rule can show that an input meets a defined condition; it does not, by itself, prove that a parasite is clinically resistant or that a medicine will fail. WHO's evidence classifications and marker summaries are periodically reviewed, so a software rule should retain its source and review context rather than presenting a marker association as an immutable clinical fact (WHO, n.d.).

The project addresses this software-engineering and information-management need through a web-based rule catalogue and assessment workflow. A user records selected *P. falciparum* marker calls against a pseudonymous sample reference. The system compares known calls to exact values in rules that have been approved and enabled by an authorized administrator. Each saved assessment records the input, outcome, rules and sources evaluated, and a version identifier for the rule set. Unknown, mixed, conflicting, missing, or untested calls are represented explicitly rather than silently treated as a reference allele.

The project is intentionally not a machine-learning experiment. It does not train a model on the MalariaGEN Pf8 dataset or infer patient-level treatment response. Pf8 is an open resource containing genomic variation information for more than 33,000 *P. falciparum* samples and is relevant to broader genomic surveillance, but it is not an input dataset used by this application (Malaria Genomic Epidemiology Network [MalariaGEN], 2025). The implemented application is a transparent research and demonstration tool for selected marker-rule evaluations.

## 1.2 Statement of the Problem

Scientific information about antimalarial resistance is distributed across research studies, surveillance datasets, and evidence reviews. A reader needs to distinguish among a marker association, a laboratory phenotype, and a clinical outcome. The evidence for different markers may vary in strength, and an individual marker may be insufficient to establish a complete resistance phenotype. Reviews of molecular surveillance also emphasize the need to strengthen systematic monitoring and interpretation of resistance-associated genes (Bamikole et al., 2025).

When marker calls and their interpretation are recorded informally, it may be difficult to determine which rule was applied, which source supported it, whether the rule was reviewed, or whether the rule changed after an assessment was produced. Inconsistent handling of missing, uncertain, mixed, or unsupported calls can create an additional risk: an absent value might be mistaken for a known reference call, or a cautious marker association might be presented as a definitive drug-resistance conclusion.

The problem addressed by this project is the absence, within the project context, of a small and accessible web workflow that brings together (a) structured entry of selected marker calls, (b) explicit source-linked exact-match rules, (c) controlled rule approval and activation, (d) clear handling of incomplete inputs, and (e) reproducible saved assessment records. The project does not attempt to solve the broader biological or clinical problem of predicting treatment response. Instead, it implements a traceable software process for comparing user-entered marker observations with a limited set of reviewed rules and clearly communicating the limits of the result.

## 1.3 Aim of the Study

The aim of this study is to design and implement a source-linked, rule-based web system for assessing selected antimalarial drug-resistance-associated marker calls in *Plasmodium falciparum*.

## 1.4 Objectives of the Study

The specific objectives are to:

1. Review relevant literature and authoritative evidence concerning antimalarial drug resistance, selected molecular markers, and the limitations of marker-based interpretation.
2. Identify functional, data, security, and explanatory requirements for a web-based marker-assessment workflow.
3. Design a versioned rule catalogue that stores exact marker conditions, scientific rationales, evidence classifications, and source records.
4. Implement authenticated workflows for submitting marker calls, evaluating them against approved and enabled rules, and saving reproducible results.
5. Implement administrator controls for drafting, submitting, approving, enabling, revising, and retiring rules, with actor-attributed audit records.
6. Test the main system behaviors, including input validation, outcome generation, rule snapshots, authentication, and ownership boundaries.
7. Present results with clear explanations that distinguish a marker-level finding from a clinical diagnosis, a complete resistance classification, or a treatment recommendation.

## 1.5 Significance of the Study

The study is significant to computer science because it demonstrates how a web application can combine authenticated user workflows, structured data entry, database persistence, deterministic rules, authorization, audit history, and evidence links. It provides an example of a rule-based system in which the conditions that lead to an output are visible and inspectable rather than hidden in an opaque prediction model.

To students and researchers, the application provides a demonstration environment for recording selected marker calls and observing how approved rules affect system outputs. Its source snapshots make it possible to review the exact interpretation and evidence attached to a saved assessment. This can support teaching about provenance, software versioning, uncertain data, and the difference between computational results and scientific conclusions.

To administrators and rule stewards, the catalogue provides a structured workflow for documenting a proposed interpretation and its source before it is allowed to affect future assessments. The approval workflow and audit trail make changes more traceable. They do not prove that the reviewer has the required scientific expertise or that a rule has independent validation.

To future development, the system supplies a basis for expanding marker coverage, strengthening evidence governance, improving usability, and conducting usability or technical evaluations. Such extensions would require additional scientific review and should not be interpreted as clinical deployment without appropriate validation, governance, and regulatory assessment.

## 1.6 Scope of the Study

The study covers the design and implementation of a Laravel-based web application for rule-based evaluation of selected *P. falciparum* marker calls. The current marker input catalogue comprises:

- PfCRT codon 76, with known calls K and T;
- PfCRT codons 72–76 haplotype, with known calls CVIET and SVMNT; and
- PfMDR1 codon 86, with known calls N and Y.

The interface also permits explicit values such as other, mixed, unknown or uncallable, not tested, conflicting, or no value provided. These values are not interpreted as known alleles. The system's rule editor accepts an exact equality condition for one supported marker call; it does not execute arbitrary expressions, statistical models, or user-supplied code.

The software scope includes authenticated assessment submission, user-owned assessment history and detail pages, sample references, optional collection dates and notes, database snapshots, source-linked rule management, audit records, and result explanations. Only rules with approved status and enabled state are considered for new assessments. Historical assessments retain the input and rule snapshots used at the time they were saved.

The project does not include new sequencing, laboratory experiments, a patient cohort, clinical trial data, direct treatment-outcome measurement, automatic import of genomic datasets, or a validated drug-specific clinical classifier. It does not cover every genetic mechanism or every antimalarial medicine. The listed calls are a limited application catalogue rather than a complete representation of parasite variation.

## 1.7 Limitations of the Study

The system's marker coverage is limited to the calls listed in Section 1.6. It cannot evaluate unrepresented variants, parasite genetic backgrounds, phenotypic measurements, mixed infections beyond explicit mixed-call entry, or clinical context that is not collected by the application. An exact-match rule can only assess the exact condition that its administrator has configured.

The output is a system-level marker assessment. It is not a measurement of drug susceptibility, an individual clinical diagnosis, a prediction of therapeutic success or failure, or a recommendation about which medicine to use. A result stating that no qualifying marker was detected does not establish susceptibility and does not exclude other resistance mechanisms.

The quality and appropriateness of a rule depend on its evidence, interpretation, and review. The application stores sources and review metadata, but it does not independently assess the truth or quality of a scientific claim. The current administrative design permits one allow-listed administrator to submit and approve a rule; it does not enforce independent second-person review.

The project is a research and demonstration application. The work does not provide external clinical validation, prospective evaluation, population-level performance estimates, or a comparison against laboratory or treatment outcomes. The use of a web application and an audit log improves traceability but does not, by itself, guarantee the scientific validity, security, or suitability of the system for clinical use.

## 1.8 Definition of Terms

**Antimalarial drug resistance:** A reduction in the susceptibility of malaria parasites to an antimalarial medicine. Its assessment may require laboratory, molecular, epidemiological, and clinical evidence.

**Assessment:** A saved application record containing a pseudonymous sample reference, submitted marker calls, a generated outcome, and a snapshot of the rule definitions and sources evaluated.

**Candidate marker:** A genetic marker for which evidence suggests a possible association but does not meet the relevant evidence threshold for a validated marker classification. In the application, candidate evidence should not be presented as a definitive clinical conclusion.

**Exact-match rule:** A condition that compares one submitted marker call with one configured expected value, such as a PfCRT codon 76 call of T.

**Evidence source:** A publication, authoritative review, dataset description, or other documented resource linked to a rule to show the basis for its rationale.

**Indeterminate result:** An outcome generated when no applicable rules are available, or when the input needed to evaluate a rule is incomplete or unsupported and no rule has already matched.

**Marker call:** The recorded genetic observation for a selected parasite locus or haplotype. The call may be a known value or an explicit uncertain state.

**Pseudonymous sample reference:** A study or laboratory code used to identify a sample in the application without recording a patient's direct identity.

**Rule set version:** A SHA-256 digest calculated from the ordered rule and source definitions used to create an assessment, enabling the saved result to identify the rule configuration evaluated.

**Validated marker:** A marker classified as validated by an evidence review such as the WHO compendium. This classification describes the marker's evidence status in that review; it does not mean that every software rule using the marker is clinically validated.

## CHAPTER TWO

# LITERATURE REVIEW

## 2.1 Introduction

This chapter reviews malaria and *P. falciparum*, antimalarial drug resistance, molecular markers, rule-based systems, and the need for careful interpretation of computational outputs. It considers work cited in the supplied sample where relevant, while adapting the review to the actual project. The project is not based on machine learning, even though the sample report discusses genomic classification models. Literature about genomic data and machine learning is therefore treated as background or related work, not as a description of the implemented system.

## 2.2 Concept of Malaria

Malaria is a parasitic infection transmitted primarily by female *Anopheles* mosquitoes. The clinical presentation and severity depend on the *Plasmodium* species, the host, immunity, and other factors. WHO surveillance and annual reporting describe malaria burden, control progress, and challenges to effective prevention and treatment (WHO, 2025). Antimalarial drug resistance is one of several concerns because medicines are an essential part of treatment and prevention strategies.

The focus of this project is not malaria diagnosis. The application does not accept a clinical symptom profile, detect parasites, or confirm infection. It starts from marker calls assumed to have been obtained elsewhere and processes only those calls against stored software rules. This distinction separates the application's computational task from laboratory diagnosis and clinical care.

## 2.3 *Plasmodium falciparum*

*Plasmodium falciparum* is a malaria parasite of major public-health importance. Its genetic diversity and ability to acquire or spread variants relevant to drug response make molecular surveillance valuable. Genome resources can support studies of parasite population structure and genetic variation. For example, the MalariaGEN Pf8 release describes genome variation data from 33,325 worldwide samples and related analysis resources (MalariaGEN, 2025).

A genomic dataset and a rule-based web application serve different purposes. A dataset can support large-scale analyses of variation, while the application in this project records a small, selected set of calls and compares them with explicit conditions. The system does not ingest Pf8 or compute population estimates. The Pf8 resource is included in this review because it appears in the supplied sample and illustrates the wider research landscape, not because it is a component of the implemented application.

## 2.4 Antimalarial Drugs

Antimalarial medicines include several drug classes and are used in different regimens according to species, severity, resistance patterns, and clinical guidance. Artemisinin-based combination therapies (ACTs) are central to treatment of uncomplicated *P. falciparum* malaria. WHO's World Malaria Report 2025 discusses the threat posed by antimalarial drug resistance and the continuing importance of monitoring medicine effectiveness (WHO, 2025).

The project narrows its demonstration context to selected markers discussed in relation to chloroquine in the WHO molecular-marker compendium. That focus does not mean that the application evaluates all antimalarial drugs or gives treatment guidance. A system intended to assess other medicines would need an appropriately reviewed evidence base and rules for the relevant drug-marker relationships, and it would need to state the limits of those relationships.

## 2.5 Antimalarial Drug Resistance

Drug resistance is a biological and public-health phenomenon, whereas a software outcome is a computational statement. The two should not be conflated. A genetic marker may be associated with altered susceptibility, but clinical treatment outcome can also depend on parasite background, drug exposure, host factors, adherence, reinfection, and other contextual variables. Therefore, a single marker call cannot generally be interpreted as a complete patient-level resistance classification.

Research on artemisinin resistance illustrates the need to integrate molecular and clinical observations. Dondorp et al. (2009) reported evidence of delayed parasite clearance associated with artemisinin resistance in *P. falciparum*. Ashley et al. (2014) documented the spread of artemisinin resistance in the Greater Mekong Subregion. Miotto et al. (2013) described multiple populations of artemisinin-resistant parasites in Cambodia. These studies concern artemisinin and should not be used as evidence that the present application can classify chloroquine response; they are cited to show the broader complexity of antimalarial resistance research.

WHO's World Malaria Report emphasizes surveillance and the threat of changing drug efficacy (WHO, 2025). The molecular-marker compendium complements such surveillance by summarizing evidence for genetic alterations associated with antimalarial resistance. The compendium distinguishes validated, candidate, potential, and unsupported evidence categories for different markers and drugs. It also notes the importance of parasite genetic background and the limitations of interpreting individual variants (WHO, n.d.).

## 2.6 Molecular Resistance Markers

Molecular markers are genetic observations that have been associated with a drug-response phenotype, clinical outcome, or another relevant measure. Their usefulness depends on the strength and consistency of the evidence, the organism and drug under study, the population context, and the way the marker is measured. A marker association is not equivalent to proof that the marker alone causes treatment failure.

The WHO compendium describes PfCRT as the primary gene associated with chloroquine resistance in *P. falciparum*. It describes the K76T substitution as necessary but not sufficient. Other PfCRT substitutions can contribute in combination or as part of broader haplotypes. CVIET and SVMNT are examples of haplotypes defined across codons 72–76, and the evidence classification for SVMNT is candidate because clinical evidence linking it to treatment failure is limited. The compendium also describes PfMDR1 N86Y as a validated marker with a modulatory rather than independent role (WHO, n.d.).

These distinctions inform the scope and wording of the software. The application's input catalogue includes PfCRT codon 76, PfCRT codons 72–76, and PfMDR1 codon 86. The rule engine does not model parasite background or combine evidence probabilistically. A configured K76T or CVIET exact-match rule records a marker-level match; it does not compute a clinical phenotype. The SVMNT candidate is retained as a draft in the demonstration configuration, not as an active decision rule.

## 2.7 Rule-Based Systems and Decision Support

A rule-based system represents some domain knowledge as explicit conditions and actions. A simple rule may be expressed as “if the observed marker call equals a specified value, record a match.” Such rules are useful when a workflow needs transparent, reproducible comparisons and when a reviewer must inspect the condition that led to a result. In this application, each rule contains a stable key and revision, marker key, expected value, name, description, scientific rationale, user-facing interpretation, evidence classification, status, and source records.

The system's rule engine is deterministic: the same marker calls and same ordered active rules produce the same evaluation logic. This is different from a trained machine-learning model. The application has no feature training, classifier fitting, learned weights, probability score, or model-validation dataset. This explicit design makes it possible to show which exact rules matched or did not match.

Clinical decision-support literature emphasizes that computerized systems may offer benefits but also introduce risks if outputs are misunderstood, poorly integrated, or treated as more authoritative than their evidence permits. Sutton et al. (2020) discuss benefits, risks, and strategies for clinical decision-support systems. The current project adopts a narrow research-demonstration role: it reports the rule result, displays the interpretation and source, and states that the output is not a diagnosis or treatment recommendation.

## 2.8 Data Quality, Missingness, and Evidence Provenance

The quality of an assessment depends on the quality and meaning of the submitted calls. A missing call is not a reference call; an unknown or conflicting call is not a known allele; and an untested marker provides no evidence about the corresponding locus. Converting these states silently into a common value would alter the meaning of the input and could produce a false match or an unjustified no-match result.

The application therefore distinguishes known marker values from other, mixed, unknown, not-tested, conflicting, and missing values. If an active rule needs a call that cannot be evaluated, the engine records an insufficient-input status. When no other rule has matched, such incomplete evaluation leads to an indeterminate outcome. When a rule has matched, the application reports the match but retains the full evaluation snapshot, including other incomplete rules. This makes the evaluation more inspectable than a single unqualified label.

Evidence provenance is equally important. A source URL alone does not establish that a rule is correct. The rule catalogue stores the scientific rationale, evidence classification, source title and URL, evidence notes, and review dates where supplied. Assessment snapshots copy rule and source details so that a later rule edit does not silently rewrite the interpretation of a prior assessment. The underlying scientific literature and WHO classifications can change, so rule owners still need periodic review.

The sample report discusses class imbalance and missing data in the context of supervised machine learning. Those issues are not part of this application's training process because the application does not train a classifier. Missing or uncertain marker calls remain relevant, however, and are handled as explicit states rather than through statistical imputation.

## 2.9 Ethical and Practical Considerations

Genomic and health-related data can be sensitive. The application asks users to use pseudonymous sample references and warns against recording patient names or other direct identifiers in notes. Assessments are associated with the authenticated user; dashboard, history, and detail access are scoped to that user. The rule catalogue is controlled through a deployment-configured administrator allow-list.

The system's output must be communicated carefully. A “resistance-associated marker pattern identified” outcome means that one or more active rules matched; it does not establish a clinical diagnosis, drug failure, or treatment resistance. “No qualifying marker detected” does not establish susceptibility. An indeterminate result indicates that the available active rules or input calls did not support a clear result. The application explicitly presents research and demonstration limitations with the output.

The software workflow includes administrator approval and activation stages, but the same authorized administrator may carry out the lifecycle actions. Consequently, the application cannot claim that rules have undergone independent peer review. A rule's classification and citation should be understood as stored metadata supplied during administration, not as an automated verification of scientific quality. Clinical use would require substantially more evidence, independent governance, validation, privacy controls, and regulatory review.

## 2.10 Review of Related Work

WHO's molecular-marker compendium is an authoritative evidence resource for associations between antimalarial drugs and genetic alterations. Its descriptions distinguish the strength of evidence and explain why some markers are not independently determinative. This project uses the compendium as a source to document selected research rules and to explain the boundaries of marker-level findings (WHO, n.d.).

The MalariaGEN Pf8 resource provides large-scale genome-variation information for *P. falciparum* and data products that can support population-genetic and resistance-marker research (MalariaGEN, 2025). In contrast to a genomic-analysis pipeline, the present application accepts a small number of user-entered calls and evaluates them against configured exact-match rules. The dataset is therefore background literature and not an implemented input.

Bamikole et al. (2025) review molecular surveillance of antimalarial drug-resistance genes in Nigeria and discuss the importance of strengthening resistance surveillance. Their review is relevant to the regional and public-health context of molecular monitoring. It does not imply that this application has collected Nigerian patient data or validates the app's local rule configuration.

Dondorp et al. (2009), Ashley et al. (2014), and Miotto et al. (2013) provide examples of research on the emergence, spread, and genetic diversity of artemisinin resistance. These works highlight that resistance research involves clinical observations, parasite genetics, and population context. They are not direct evidence for the application's chloroquine rules, but they support the broader need to avoid interpreting a single genetic feature as a complete drug-response prediction.

Sutton et al. (2020) review clinical decision-support systems and describe both potential benefits and risks. Their analysis supports the design emphasis on explainable outputs, visible limitations, and the careful placement of software in a decision-making workflow. The project itself does not function as clinical decision support in patient care; it is a research and demonstration application.

## 2.11 Research Gap

The literature and evidence resources described above provide scientific findings, surveillance data, and broader guidance for antimalarial resistance monitoring. However, the project identified a practical software gap in its own academic context: there was no integrated demonstration workflow that allowed an authorized reviewer to record an exact marker condition, connect it to a rationale and source, control whether it affected future assessments, and preserve the precise rule version used for each saved result.

This project addresses that bounded gap by implementing an authenticated, source-linked rule catalogue and a deterministic assessment workflow for selected marker calls. It includes validation of known and uncertain calls, lifecycle control for rules, user-scoped assessment records, audit history, saved rule/source snapshots, and explanatory outcome text. The contribution is in transparent software implementation and traceability. It is not the discovery of new biological markers, a complete drug-resistance model, or clinical validation of any marker.

## CHAPTER THREE

# METHODOLOGY AND SYSTEM DESIGN

## 3.1 Research Methodology

This study adopts an applied system-development methodology. The work identifies a defined information-management problem, translates it into functional and safety requirements, designs a database-backed web application, implements the required workflows, and tests the observable software behavior. The scientific content is grounded in documented sources, especially WHO's molecular-marker compendium, but the project does not conduct new laboratory experiments or collect clinical treatment outcomes.

The methodological unit of evaluation is a rule assessment, not a patient-level prediction. A known marker call is compared with an exact value in a rule that is approved and enabled. The software records whether a rule matched, did not match, or could not be evaluated because of incomplete input. It then generates one of the application's marker-level outcomes. No model is trained, and no sensitivity, specificity, accuracy, precision, recall, or clinical performance estimate is calculated. Such metrics would require a properly defined, independent reference standard and a suitable evaluation dataset, neither of which is part of this implementation.

## 3.2 System Development Methodology

The application was developed incrementally. The work was separated into connected stages so that the domain model, rule engine, data workflows, interfaces, authorization, and tests could be implemented and checked in sequence. The stages are summarized below.

| Stage | Activities | Main output |
|---|---|---|
| Requirements and scope | Define supported markers, user roles, input states, rule lifecycle, outcomes, and non-clinical limitations | Requirements and project boundaries |
| Domain and database design | Define assessment, rule, source, audit, and user relationships; define outcome and rule statuses | Database schema and domain model |
| Rule-engine implementation | Sort and evaluate eligible rules; preserve match and insufficient-input states; generate result explanations and rule-set digest | Deterministic assessment engine |
| Workflow implementation | Build authenticated forms, assessment history/detail, dashboard, and administrator rule catalogue | Browser-based application |
| Security and traceability | Add owner-scoped access, admin allow-list policies, transactional rule transitions, audits, and snapshots | Controlled application behavior |
| Verification | Add unit and feature tests for evaluation, validation, snapshots, authorization, and visible results; build frontend assets | Test evidence and production assets |

This incremental approach permits changes to be reviewed at the component level. It does not constitute a formal clinical software-development lifecycle or regulatory validation process.

## 3.3 System Requirements and Users

The system has two principal user personas: an authenticated researcher who records assessments and an allow-listed administrator who manages the rule catalogue. Email verification is required for assessment workflows. Administrative access is configured through the deployment environment rather than through user self-promotion.

### 3.3.1 Functional Requirements

| ID | Functional requirement |
|---|---|
| FR1 | The system shall require authentication for assessment pages. |
| FR2 | The system shall allow a user to enter a pseudonymous sample reference, optional collection date and notes, and supported marker calls. |
| FR3 | The system shall validate marker calls against the supported known and explicit uncertain states. |
| FR4 | The system shall evaluate only rules whose status is approved and whose enabled flag is true. |
| FR5 | The system shall display rule-level match, non-match, or insufficient-input information. |
| FR6 | The system shall produce a resistance-associated-pattern, no-qualifying-marker, or indeterminate outcome according to the engine logic. |
| FR7 | The system shall save input and evaluation snapshots, the result explanation, assessment time, and rule-set version. |
| FR8 | The system shall allow users to search/filter their own assessment history and open their own saved assessment details. |
| FR9 | The system shall allow authorized administrators to create/edit drafts and submit, approve, enable, retire, and review rules. |
| FR10 | The system shall store rule sources and actor-attributed before/after audit snapshots for rule lifecycle changes. |
| FR11 | The system shall state that results are marker-level research findings and not clinical decisions. |

### 3.3.2 Non-Functional Requirements

- **Security:** users may only access their own assessment records; rule management requires administrator authorization.
- **Integrity:** rule transitions are recorded, and assessment snapshots preserve the definition used at the time of evaluation.
- **Explainability:** outputs identify the matched or unmatched rules and display their interpretations and evidence sources.
- **Input safety:** unsupported or invalid calls are rejected; missing and uncertain calls are not converted into known values.
- **Usability:** the assessment page provides clear labels and result explanations, including a plain-language card for novice readers.
- **Maintainability:** the application follows the existing Laravel, Livewire, Blade, and Flux structure.
- **Reproducibility:** the assessment record includes the ordered rule/source snapshot and a SHA-256 digest of the rule set.

## 3.4 Marker and Rule Representation

The marker catalogue defines a finite set of supported marker keys. Each key maps to the gene, locus label, description, known values, and recognized call states. A rule uses one marker key and one expected known value. For example, a rule may specify that the value for `pfcrt_k76` must equal `T`. The engine does not combine the call with a geographic, patient, treatment, or laboratory phenotype variable.

Each rule record contains:

| Field | Purpose |
|---|---|
| Stable key and revision | Identify the logical rule and distinguish revisions |
| Marker key and expected value | Define the exact condition evaluated |
| Name and description | Identify and summarize the rule |
| Scientific rationale | Record the evidence-based reasoning supplied by the administrator |
| Interpretation | Provide the rule-specific user-facing explanation |
| Evidence classification | Store a classification such as validated, candidate, or other |
| Status and enabled flag | Control whether the rule may be considered for future assessments |
| Creator and reviewer metadata | Attribute administrative actions |
| Source records | Store title, HTTPS URL, DOI/date if available, evidence notes, and review date |

The application workflow separates drafting, review, approval, activation, and retirement. Only an approved and enabled rule is evaluated. The demonstration configuration has used a WHO-linked PfCRT K76T rule and a WHO-linked PfCRT CVIET rule. SVMNT has been documented as a candidate draft and is not enabled. This is a local demonstration configuration; rules are not assumed to be installed in every deployment.

## 3.5 Assessment Evaluation Method

For each assessment, the application obtains the approved and enabled rules, loads their source records, orders the rules by stable key and revision, and converts them into a snapshot. The engine evaluates each submitted marker call against the rule's expected value.

The evaluation logic is:

```text
INPUT: submitted marker calls, approved-and-enabled rule snapshots

Sort rules by stable key and revision.
Create a SHA-256 digest from the ordered rule/source definitions.
For each rule:
    If its marker call is a supported known value equal to expected value:
        record "matched".
    Else if its marker call is missing or not a supported known value:
        record "insufficient_input".
    Else:
        record "not_matched".

If at least one rule matched:
    outcome = "Resistance-associated marker pattern identified".
Else if there are no eligible rules:
    outcome = "Indeterminate or insufficient information".
Else if any eligible rule had insufficient input:
    outcome = "Indeterminate or insufficient information".
Else:
    outcome = "No qualifying marker detected".

Save the input, result, explanation, evaluated rules and sources, and digest.
```

The ordering of the conditions is important: a matched rule produces the marker-pattern outcome even if another rule could not be evaluated. The details of each rule remain visible in the evaluation snapshot so that the user can see both results. A no-match outcome is only produced when the eligible rules were evaluable and none matched. It is not a susceptibility statement.

## 3.6 System Architecture

The system uses a conventional web-application architecture. A browser presents Blade and Livewire interfaces. Livewire components receive validated user actions and delegate assessment creation to an application action. The domain engine evaluates rules without querying the database itself. Eloquent models and database transactions persist assessments, rules, sources, and audit records in the configured database.

```text
Research user / administrator
            |
            v
Browser interface (Blade, Livewire, Flux)
            |
            v
Authentication, validation, and authorization
            |
            +------------------------------+
            |                              |
            v                              v
Assessment application action       Rule catalogue workflow
            |                              |
            v                              v
Deterministic rule engine           Rule/source/audit records
            |
            v
Assessment + input/evaluation snapshots
            |
            v
Database persistence and result page
```

The system does not contact an external genomic database at assessment time, and it does not call an AI or machine-learning service. Rule definitions are maintained through the administrator workflow and are evaluated locally by the application.

## 3.7 Database Design

The principal entities and their roles are shown below.

| Entity | Main information stored | Relationship or purpose |
|---|---|---|
| `users` | Authenticated account and Fortify-related account data | Owns assessments; allow-listed users may administer rules |
| `assessments` | User ID, submission token, sample reference, collection date, notes, input snapshot, outcome, explanation, rule-set version, evaluation snapshot, assessment time | Belongs to one user; unique per user/submission token |
| `assessment_rules` | Stable key, revision, marker key, expected value, descriptions, rationale, interpretation, evidence classification, status, enabled state, creator/reviewer attribution | Has many sources and audit records |
| `assessment_rule_sources` | Title, URL, DOI, publication date, evidence notes, review date | Belongs to one rule |
| `assessment_rule_audits` | Actor, action, before snapshot, after snapshot, timestamps | Records rule lifecycle and change history |

The `assessments` table stores JSON input and evaluation snapshots in addition to the result fields. This allows historical results to retain the rule definitions and sources used when evaluated, even if a rule is later edited, retired, or superseded. The `rule_set_version` field stores the SHA-256 digest calculated from the ordered rule definitions. Database foreign keys associate assessments with their owner, and indexes support user-scoped history queries.

## 3.8 System Workflow

### 3.8.1 Administrator Workflow

1. An allow-listed administrator signs in and opens the scientific rule catalogue.
2. The administrator enters a stable rule key, name, supported marker, expected value, description, scientific rationale, interpretation, evidence classification, and at least one evidence source.
3. The application saves the rule as a disabled draft and records an audit event.
4. The administrator submits the draft for review. The rule remains inactive.
5. The administrator approves the rule after review and then separately enables it.
6. Only after activation does the rule affect new assessments.
7. The administrator may retire a rule or create a later revision. Rule changes retain audit history.

The system does not require the approver to be different from the submitter. The lifecycle is an application control, not a guarantee of independent scientific review.

### 3.8.2 Research Assessment Workflow

1. A verified user signs in and selects a new assessment.
2. The user enters a pseudonymous sample reference, optional date and non-identifying note, and the observed supported marker calls.
3. The application validates that values are recognized for the selected marker. Invalid values are rejected.
4. The application loads the rules that are approved and enabled, together with their source records.
5. The engine evaluates exact matches and records match, non-match, or insufficient-input status for each rule.
6. The system derives one overall marker-level outcome and generates a SHA-256 rule-set version.
7. The assessment, input, and evaluation snapshots are saved.
8. The user sees the outcome, plain-language explanation, sample metadata, marker calls, rules, and source links.
9. The user can later reopen the saved result from their own assessment history.

## 3.9 Use-Case Description

| Actor | Use case | Description |
|---|---|---|
| Guest | Open protected assessment page | Redirected to authentication |
| Verified user | Submit assessment | Enter pseudonymous sample details and supported calls |
| Verified user | View assessment result | Read outcome, plain-language explanation, rule matches, and evidence |
| Verified user | Search assessment history | Filter and reopen only records owned by that account |
| Administrator | Create or edit rule draft | Record exact condition, rationale, interpretation, classification, and source |
| Administrator | Submit or approve rule | Move rule through the configured lifecycle; each transition is audited |
| Administrator | Enable or retire rule | Control whether the rule affects future assessments |
| Administrator | Review rule history | Inspect attributed before/after changes |

## 3.10 Technology Stack

The implementation uses PHP 8.4 and Laravel 13 for application services, routing, authentication integration, authorization, and Eloquent persistence. The user interface uses Blade, Livewire 4, Flux UI, Tailwind CSS 4, and Vite. MySQL is used for normal application operation, while automated tests use SQLite in memory. Fortify provides authentication workflows, with existing support for email verification, passkeys, and two-factor authentication. Pest is used for automated tests.

This stack supports a server-rendered, database-backed application. It is not a machine-learning stack: the project does not use scikit-learn, Pandas, a trained model artifact, prediction probabilities, or a Python/Flask service. Framework documentation provides implementation guidance but does not establish clinical validity (Laravel, n.d.; Livewire, n.d.).

## 3.11 Security and Privacy Design

Authentication is required for assessment routes. Assessment lookup is scoped through the signed-in user's relationship, and policy authorization is applied when opening a result. A request for another user's assessment returns not found to avoid disclosing that the record exists. Rule catalogue access is authorized through the configured administrator email allow-list.

Assessment submission uses validation for sample and marker fields. Rule lifecycle operations use authorization checks and database transactions. Audit records include the actor and before/after rule snapshots. Assessments capture their input and rule snapshots so later changes do not silently rewrite the historical evaluation. The system instructs users to use pseudonymous references and not to enter direct personal identifiers in notes.

These controls are project-level safeguards. They do not replace a formal privacy impact assessment, penetration test, production security review, secure hosting, or institutional ethics review. Actual production deployment must use strong credentials, protected secrets, HTTPS, appropriate backups, monitoring, and access policies.

## 3.12 Testing and Verification Method

The verification approach focuses on observable application behavior rather than clinical prediction. Domain tests examine deterministic rule evaluation, including matching calls, non-matching calls, no active rules, and incomplete inputs. Feature tests exercise authenticated assessment submission, validation of unsupported marker values, exclusion of pending rules, persistence of source/rule snapshots, owner-scoped access, assessment-history filtering, dashboard scoping, and rendering of outcome colors and plain-language explanations.

Rule administration tests examine permitted transitions and ensure that lifecycle actions are authorized and audited. Frontend build checks confirm that the Blade/Tailwind assets can be produced. These tests can show that the implemented software follows its specified workflow. They cannot establish that the biological rule is valid, that marker calls are accurate, or that the system predicts clinical outcomes.

Representative verification cases include:

| Test input or condition | Expected software behavior |
|---|---|
| A known marker value equals an active rule | Rule is recorded as matched; marker-pattern outcome is produced |
| A known value differs from every active rule | Rules are recorded as not matched; no-qualifying-marker outcome is produced if all are evaluable |
| No rules are approved and enabled | Indeterminate outcome; no rule is evaluated |
| Required call is missing or explicitly uncertain, with no match | Indeterminate outcome |
| A rule is pending review or disabled | It does not affect a saved assessment |
| An invalid marker value is submitted | Validation error; assessment is not saved |
| A rule changes after an assessment is saved | Opening the historical result still shows the stored rule/source snapshot |
| A user requests another user's result | Access is refused without revealing the record |

No sensitivity, specificity, clinical accuracy, or treatment-response metric is reported because the project has no independent clinical reference dataset or validation design.

## 3.13 Ethical Considerations and Methodological Boundaries

The project does not recruit patients, collect clinical outcomes, or conduct laboratory work. Demonstration records should use synthetic sample references and should not contain personal health information. If real genomic or clinical data are introduced in future work, the project would require appropriate ethics review, data governance, consent or lawful basis, privacy safeguards, and controlled access.

The labels and rule explanations must be read only within the scope of the application. A rule match is evidence that the input satisfied an exact condition. It is not evidence that the parasite will survive treatment. A no-match outcome only indicates that none of the active exact-match rules qualified; it must not be interpreted as drug susceptibility. A candidate rule remains inactive unless the authorized workflow approves and enables it, and even activation does not independently validate the underlying scientific claim.

The application's design prioritizes transparency and reproducibility over broad biological coverage. Its appropriate use is educational, demonstrative, and research-oriented. Clinical or public-health deployment would require independent scientific review of the rule set, external validation against suitable reference standards, assessment across relevant populations and parasite backgrounds, usability evaluation, security review, and all applicable regulatory and institutional approvals.

## CHAPTER FOUR

# SYSTEM IMPLEMENTATION AND RESULTS

## 4.1 Introduction

This chapter describes the implementation of the Antimalaria Research application and presents the results obtained from verification of the implemented modules. The application is a web-based, rule-based system for recording selected *Plasmodium falciparum* molecular-marker calls and evaluating them against a controlled catalogue of exact-match rules. It was implemented as a database-backed Laravel application rather than as a clinical diagnostic or treatment-selection system.

The implementation translated the design specifications in Chapter Three into functional software components. These components include authenticated account workflows, a marker-call assessment form, a deterministic assessment engine, assessment history and result pages, an administrator rule catalogue, rule lifecycle controls, evidence-source records, audit records, and immutable assessment snapshots. The work was completed as a server-rendered web application accessible through a browser.

The chapter does not claim that the application was clinically validated or deployed as a production health-information system. The observed results demonstrate software implementation and verification only. Biological rules, clinical interpretation, and treatment decisions require qualified scientific and clinical review outside the scope of this project.

## 4.2 System Implementation

The system was implemented using PHP 8.4 and the Laravel 13 framework. Laravel routes, controllers, Livewire components, Blade templates, Eloquent models, database migrations, policies, application actions, and domain services were used to separate browser interaction from assessment and rule-management logic.

The principal technologies and their roles are shown in Table 4.1.

| Component | Technology or implementation | Purpose |
|---|---|---|
| Application framework | Laravel 13 | Routing, authentication integration, authorization, database access, validation, and application services |
| Interface | Blade, Livewire 4, Flux UI, Tailwind CSS 4 | Server-rendered and interactive browser interfaces |
| Assessment engine | PHP domain class | Deterministic exact-match evaluation of submitted marker calls |
| Persistence | Eloquent models and migrations | Storage of users, assessments, rules, sources, and audit records |
| Authentication | Laravel Fortify | Registration, login, email verification, password recovery, passkeys, and two-factor authentication |
| Database | MySQL for application use and SQLite for automated tests | Persistent application data and isolated test execution |
| Frontend build | Vite | Compilation and production generation of CSS and JavaScript assets |
| Test framework | Pest 5 | Unit and feature verification of assessment and rule-management behavior |

The application does not use a machine-learning model, an external genomic database, or an artificial-intelligence service when producing an assessment. The assessment process is performed locally using explicit rule data and submitted marker calls.

## 4.3 Core Implementation Modules

### 4.3.1 Landing and Authentication Module

The landing page provides an introduction to the application, a concise explanation of the assessment workflow, links to the authentication pages, and prominent academic and clinical limitations. A guest can open the landing page, while assessment pages are protected by authentication and email-verification middleware.

The authentication module uses Laravel Fortify and existing application settings to provide account registration, sign-in, email verification, password reset, password confirmation, passkeys, and two-factor authentication. Authentication is necessary because assessments are associated with the signed-in account and must not be visible to unauthorised users.

**Figure 4.1: Application welcome page**

*Screenshot location: Insert a full-page capture of the local application welcome page showing the heading, assessment workflow, and methodological limitation section.*

**Figure 4.2: Registration page**

*Screenshot location: Insert a capture of the account registration interface.*

**Figure 4.3: Login page**

*Screenshot location: Insert a capture of the login interface showing the account authentication form.*

### 4.3.2 Research Dashboard

The dashboard is available to an authenticated and verified user. It displays the number of assessments owned by the user, the number of approved and enabled rules, and the user's most recent assessments. The page also lists the three application outcome categories and the number of saved records in each category.

The dashboard does not show assessments belonging to other users. This owner-scoping is implemented at the route and query level. Its function is to provide a summary and a navigation point for creating a new assessment or reviewing saved records.

**Figure 4.4: Research dashboard**

*Screenshot location: Insert a capture of the authenticated dashboard showing its assessment counts, active-rule count, and recent-assessment table.*

### 4.3.3 Marker-Assessment Input Module

The assessment form allows a verified user to enter a pseudonymous sample reference, an optional collection date, optional non-identifying notes, and calls for the supported markers. The supported catalogue contains PfCRT codon 76, PfCRT codons 72–76 haplotype, and PfMDR1 codon 86.

The form distinguishes known values from missing and uncertain states. PfCRT codon 76 supports K and T; PfCRT codons 72–76 supports CVIET and SVMNT; and PfMDR1 codon 86 supports N and Y. In addition, a user may explicitly select other, mixed, unknown or uncallable, conflicting, or not tested. Leaving a marker blank produces a missing state. These states are rejected as known values and are retained as insufficient input during engine evaluation.

Validation prevents unsupported marker values, an absent sample reference, a collection date in the future, and excessively long text fields. The Livewire component generates a locked submission token and delegates persistence to a CreateAssessment application action. The token makes repeated submission attempts idempotent.

**Figure 4.5: New marker-assessment form**

*Screenshot location: Insert a capture showing the sample reference, collection date, notes, and the three supported marker-call sections.*

### 4.3.4 Rule-Evaluation Module

The rule-evaluation engine receives a marker-call array and an ordered list of approved and enabled rule snapshots. For each rule, the engine determines whether the corresponding marker call is a known supported value and whether it exactly equals the rule's expected value.

Three rule-level statuses are produced:

1. **Matched**, where the known submitted value equals the exact expected value.
2. **Not matched**, where the call is known but does not equal the expected value.
3. **Insufficient input**, where the call is missing or is not a supported known value.

The overall outcome is derived according to the following precedence:

1. At least one rule matched: the result is resistance-associated marker pattern identified.
2. No approved and enabled rules existed: the result is indeterminate or insufficient information.
3. No rule matched and at least one rule had insufficient input: the result is indeterminate or insufficient information.
4. All applicable rules were evaluable and none matched: the result is no qualifying marker detected.

The engine generates a SHA-256 rule-set version from the ordered rule and source definitions. The CreateAssessment action saves the input snapshot, result code, explanation, evaluated rules and sources, and rule-set version in the assessment transaction.

**Figure 4.6: Resistance-associated marker-pattern result**

*Screenshot location: Insert a capture of the assessment-result page showing the application outcome, plain-language explanation, submitted calls, and rule snapshot.*

**Figure 4.7: No-qualifying-marker or indeterminate result**

*Screenshot location: Insert a capture of the applicable caution result page. If possible, show both outcome styles as separate examples.*

### 4.3.5 Assessment History and Detail Module

The assessment-history page allows a user to filter their own records by sample reference, outcome, start date, and end date. Records are paginated and ordered by assessment time. A detail action opens the associated saved result.

The detail page displays the sample reference, collection date, result explanation, plain-language interpretation, submitted calls, rule-evaluation statuses, rule rationale, evidence classification, and evidence-source links. Historical results are not recalculated. If a rule or source is edited later, the stored assessment still displays the data recorded when the assessment was created.

**Figure 4.8: Assessment-history page**

*Screenshot location: Insert a capture of the user's filtered and paginated assessment-history table.*

**Figure 4.9: Saved assessment-detail page**

*Screenshot location: Insert a capture showing the outcome card, marker calls, and rule-evaluation snapshot.*

### 4.3.6 Scientific Rule-Catalogue Module

The rule-catalogue interface is restricted to allow-listed administrator accounts configured through the `ANTIMALARIA_ADMIN_EMAILS` environment variable. It supports creation and editing of rule drafts, submission for review, approval, activation, retirement, and revision management.

A rule contains a stable key, revision number, exact marker key and expected call, name, description, scientific rationale, user-facing interpretation, evidence classification, status, enabled state, creator, reviewer, and source records. The rule editor requires at least one evidence source containing a title and HTTPS URL before a rule can be submitted or approved.

The status and enabled fields are controlled separately. A draft or pending rule cannot affect assessments. An approved rule also remains inactive until it is enabled. Activating a new revision supersedes and retires the previously enabled revision with the same stable key. Rule lifecycle actions are performed transactionally and recorded in an actor-attributed audit table.

**Figure 4.10: Scientific rule-catalogue interface**

*Screenshot location: Insert a capture of the rule editor and the catalogue table showing rule status and lifecycle controls.*

**Figure 4.11: Rule lifecycle and audit information**

*Screenshot location: Insert a capture showing a rule's lifecycle state, creator or reviewer data, and before-and-after audit entries.*

## 4.4 Database and Security Implementation

The database design contains separate tables for users, assessments, rules, sources, and rule audits. Key relationships are shown in Table 4.2.

| Table | Main implementation role |
|---|---|
| `users` | Stores authenticated account details and Fortify-related account attributes |
| `assessments` | Stores the owner, pseudonymous sample reference, input snapshot, result, explanation, rule-set version, evaluation snapshot, and assessment time |
| `assessment_rules` | Stores the stable key, revision, exact marker condition, scientific content, evidence classification, review state, enabled state, and administrator attribution |
| `assessment_rule_sources` | Stores evidence title, HTTPS URL, DOI, publication date, evidence notes, and review date |
| `assessment_rule_audits` | Stores the actor, lifecycle action, before snapshot, and after snapshot |

The main security measures implemented in the application are owner-scoped assessment access, administrator policy checks, an environment-configured administrator allow-list, validation of sample and marker fields, HTTPS-source validation for rule citations, database transactions for rule transitions, audit snapshots, and immutable assessment snapshots.

The assessment detail route obtains the record through the authenticated user's `assessments` relationship and applies an assessment policy. A request for a record owned by another account returns not found. The rule-catalogue route uses the AssessmentRule policy and allow-list configuration to prevent non-administrators from viewing or changing rule data.

The system instructs users to use pseudonymous sample references and to avoid patient names or other direct identifiers. These safeguards reduce disclosure risk but do not replace institutional ethics approval, formal security review, secure hosting, protected backups, or regulatory assessment.

## 4.5 System Interfaces

The interfaces were designed to be clear and responsive across desktop and mobile-width browser layouts. Flux and Tailwind components provide labels, inputs, cards, badges, tables, callouts, and navigation. Outcome panels use distinct border and background colours for resistance-associated-pattern, no-qualifying-marker, and indeterminate results.

The interfaces consistently present the research-only purpose of the application. The assessment form warns that the system does not diagnose malaria, establish susceptibility or resistance, or recommend treatment. Result pages repeat this warning and explain the outcome in plain language.

Table 4.3 summarises the principal interfaces implemented.

| Interface | Actor | Main function |
|---|---|---|
| Welcome page | Guest or verified user | Explain the application and its workflow |
| Registration and login pages | Guest or existing user | Authenticate account access |
| Research dashboard | Verified user | View personal metrics and recent assessments |
| Assessment form | Verified user | Submit pseudonymous sample details and marker calls |
| Assessment result | Verified user | Review outcome, calls, rules, and sources |
| Assessment history | Verified user | Search and reopen account-owned assessments |
| Scientific rule catalogue | Allow-listed administrator | Draft, review, approve, enable, revise, and retire rules |

## 4.6 Results of Implementation

The implementation produced a browser-based application in which authenticated users can create, save, filter, and reopen marker assessments. The core workflow operates through one server-rendered Laravel application and a shared relational database.

### 4.6.1 Assessment-Submission Result

Verification showed that the assessment form accepts valid known calls and explicit uncertain or missing states. Unsupported values are rejected before persistence. A saved assessment contains the sample metadata, input snapshot, outcome, explanation, evaluated-rule snapshot, source snapshot, and SHA-256 rule-set version.

The system also demonstrated the expected three outcome categories. A matching known call produces a resistance-associated marker-pattern outcome. Known calls that do not match all active rules produce no qualifying marker only when the rules could be evaluated. Missing, unknown, mixed, conflicting, not-tested, unsupported, or unavailable-rule conditions produce an indeterminate result.

### 4.6.2 Rule-Catalogue Result

The rule-catalogue workflow successfully separated drafting, pending review, approval, activation, and retirement. Pending or draft rules did not affect assessments. Only approved and enabled rules were loaded into the assessment engine.

Revision verification showed that enabling a new revision of a stable rule retires the previous enabled revision. The saved assessment remains linked to its original rule and source snapshot even if the catalogue is changed later.

### 4.6.3 Authentication and Ownership Result

The application protects assessment routes with authentication and email-verification requirements. Dashboard and assessment-history queries are scoped to the signed-in account. Assessment detail lookup is owner-scoped and protected by policy authorization. Automated verification confirmed that a user cannot open another account's assessment.

Rule administration is restricted to the configured allow-list. Automated verification confirmed that a user outside the allow-list receives a forbidden response when attempting to open the rule catalogue.

### 4.6.4 Snapshot and Traceability Result

The saved assessment model preserves the input and evaluated-rule snapshot as JSON. Therefore, a later change to a rule name, interpretation, or source does not rewrite a historical result. The rule-set version provides an additional identifier derived from the ordered rule and source definitions used at assessment time.

Audit records preserve actor-attributed before-and-after snapshots for rule creation, editing, lifecycle transitions, enabling, superseding, and retirement. This supports software-level traceability but does not itself prove that a scientific reviewer is independent or scientifically qualified.

### 4.6.5 Automated Verification Result

The application test suite passed 65 tests with 200 assertions. These tests cover authentication, email verification, dashboard access, assessment submission, invalid calls, pending rules, outcome rendering, active-rule snapshots, ownership boundaries, assessment history, rule lifecycle transitions, rule revision, audit records, and seeding of the designated administrator account.

The frontend assets were also built successfully with Vite, confirming that the Blade, Livewire, Tailwind, and Flux interface resources can be compiled for production-style frontend delivery.

Table 4.4 summarises representative implementation results.

| Test condition | Observed result |
|---|---|
| Guest opens assessment page | Redirected to login |
| Known call matches an active exact-match rule | Marker-pattern outcome produced and rule recorded as matched |
| Known call does not match active rules | No-qualifying-marker outcome produced only if all inputs were evaluable |
| Missing or uncertain call | Indeterminate outcome and insufficient-input status |
| Unsupported marker call | Validation error and no assessment persisted |
| Pending or draft rule | Rule excluded from assessment evaluation |
| Rule changes after assessment | Historical result still displays the original stored snapshot |
| User requests another user's record | Record refused without revealing it |
| Non-administrator opens catalogue | Forbidden response |
| Administrator enables a revised rule | Previous enabled revision retired and revision audit recorded |

The test evidence verifies implemented software behaviour. It does not measure clinical accuracy, sensitivity, specificity, treatment response, or clinical usefulness.

## 4.7 Discussion of Findings

### 4.7.1 Alignment with the Research Objectives

The implementation addresses the objectives stated in Chapter One in the following ways.

1. **A web workflow for marker calls:** the application provides authenticated input for a pseudonymous sample reference and selected molecular-marker calls.
2. **A source-linked rule catalogue:** administrators can associate an exact marker condition with a rationale, evidence classification, and evidence source.
3. **Controlled rule activation:** only approved and enabled rules participate in new assessments.
4. **Transparent assessment outcomes:** the application reports matched rules and clearly distinguishes marker-pattern, no-qualifying-marker, and indeterminate outcomes.
5. **Reproducible saved records:** assessments retain the submitted input, evaluated rules, sources, explanation, and rule-set version.
6. **Account and rule security:** owner-scoped access and administrator policy controls limit access to assessment and rule-management data.
7. **Auditability:** rule lifecycle and revision changes are recorded with actor and before-and-after snapshots.
8. **Clear scientific boundaries:** interface and result text state that the output is not a diagnosis, resistance determination, susceptibility determination, or treatment recommendation.

These objectives were implemented within the stated research and demonstration scope. The project did not add laboratory sequencing, patient recruitment, a clinical outcome dataset, or a trained prediction model.

### 4.7.2 Comparison with the Intended Manual or Informal Process

An informal process for marker interpretation can leave uncertainty about which rule was used, whether it was active, whether a source was cited, or whether a rule changed after a record was created. The implemented system reduces this ambiguity by storing an exact rule snapshot for each saved assessment and separately listing match, not-match, and insufficient-input statuses.

The application also prevents missing or uncertain calls from being silently converted into reference alleles. This is an important improvement over a process that might treat an empty field as a negative or known reference call. Nevertheless, the application cannot determine the biological validity of a rule from a source link alone. Scientific review remains necessary.

### 4.7.3 Security and Privacy Findings

User ownership is enforced for both assessment history and assessment detail access. Rule management is restricted by policies and the administrator allow-list. Audit data records rule changes but also contains before-and-after values that require secure database administration and appropriate retention.

The application does not implement a formal patient privacy model because it intentionally expects pseudonymous sample references. A future clinical or population deployment would require a privacy impact assessment, institutional approval, appropriate consent or lawful basis, data-retention policies, role separation, access monitoring, and independent security testing.

### 4.7.4 Limitations Observed

Several limitations are evident in the implementation:

1. The marker catalogue is limited to three selected loci or haplotypes.
2. No scientific rule is approved or enabled by default.
3. The rule engine applies exact equality only and cannot represent probabilistic or multi-marker biological models.
4. The system does not import sequencing files or laboratory data.
5. The system does not contact a live Remita-like payment service, laboratory information system, or genomic database.
6. The application has not undergone external clinical, laboratory, usability, or population-level validation.
7. The administrator workflow does not enforce independent second-person scientific approval.
8. The outcome cannot establish a complete resistance phenotype, clinical susceptibility, treatment success, or treatment failure.
9. Deployment and operation require stable internet access, secure hosting, backups, monitoring, and appropriate database administration.

These limitations should be retained when the project report is presented and when the system is demonstrated. They are not implementation defects in isolation, but boundaries that prevent the system from being represented as a clinically validated tool.

### 4.7.5 Implications of the Findings

The project demonstrates that a Laravel-based rule system can combine authentication, structured marker entry, exact-rule evaluation, evidence linking, versioning, audit history, and owner-scoped assessment retrieval. It provides a practical foundation for transparent academic research workflows.

The results also show why evidence governance is important. Adding an exact-match rule is not sufficient to establish scientific validity. The administrator, source material, evidence classification, revisions, and intended use must be reviewed before activation. The system exposes this boundary rather than hiding it inside a trained model or a single score.

## 4.8 Summary

This chapter presented the implementation and verified results of the Antimalaria Research application. The implementation provides authenticated assessment submission, deterministic exact-match evaluation, owner-scoped history and detail views, source-linked and versioned rules, administrator lifecycle controls, audit records, and immutable assessment snapshots.

The application was verified using 65 automated tests and a successful frontend production build. The tests confirmed the main assessment, validation, authentication, ownership, snapshot, rule-lifecycle, and rule-revision behaviours. The results demonstrate that the software requirements were implemented, while the scientific and clinical limits remain explicit.

## CHAPTER FIVE

# SUMMARY, CONCLUSION AND RECOMMENDATIONS

## 5.1 Summary of the Study

The study was undertaken to design and implement a source-linked, rule-based web system for assessing selected antimalarial drug-resistance-associated molecular-marker calls in *Plasmodium falciparum*. It addressed the need for transparent and reproducible record keeping around exact marker conditions, evidence sources, rule activation, and saved assessment outcomes.

The study covered the review of relevant malaria and molecular-resistance literature, requirements analysis, system design, database modelling, rule-engine implementation, interface development, security design, and automated verification. The initial marker catalogue is intentionally limited to PfCRT codon 76, PfCRT codons 72–76 haplotype, and PfMDR1 codon 86.

The application uses Laravel 13, PHP 8.4, Blade, Livewire 4, Flux UI, Tailwind CSS 4, and Vite. Fortify provides authentication features. Eloquent and relational database migrations support users, assessments, rules, sources, and audits. The assessment engine compares submitted calls with approved and enabled exact-match rules and produces one of three cautious outcome categories.

The final implementation does not train or use a machine-learning model. It also does not claim to diagnose malaria or predict clinical drug resistance or treatment outcome. Its appropriate role is academic research and demonstration with qualified scientific interpretation.

## 5.2 Summary of the Implementation

The implemented system provides the following principal functions:

1. Authenticated and email-verified access.
2. Pseudonymous sample-reference, collection-date, and non-identifying note entry.
3. Input of supported known marker calls and explicit uncertain or missing states.
4. Deterministic exact-match evaluation against approved and enabled rules.
5. Resistance-associated-pattern, no-qualifying-marker, and indeterminate outcomes.
6. Immutable assessment input and rule-evaluation snapshots.
7. A SHA-256 rule-set version for traceability.
8. User-owned assessment history with filtering and pagination.
9. A rule catalogue restricted to allow-listed administrators.
10. Draft, pending-review, approved, enabled, retired, and revised rule states.
11. Actor-attributed before-and-after audit records.
12. Source-linked rule explanations and visible scientific limitations.

The automated test suite passed 65 tests with 200 assertions, and the frontend production build completed successfully. The observed results confirm that the implemented workflows operate according to the project's software specifications.

## 5.3 Conclusion

The project successfully demonstrates the design and implementation of a transparent web-based marker-assessment system. It brings selected marker calls, exact-match rules, scientific rationale, evidence sources, rule activation, assessment snapshots, owner-scoped access, and audit records into one integrated Laravel application.

The system meets the information-management objectives of the study. It makes rule conditions visible, prevents unsupported calls from being silently interpreted as known alleles, and preserves the exact rule configuration used for a historical assessment. These features improve traceability compared with an informal or undocumented interpretation process.

However, the project does not establish biological or clinical validity. A source-linked rule remains dependent on the quality and relevance of the evidence and on qualified review. The application is not a substitute for laboratory testing, clinical judgement, independent validation, or current institutional treatment guidance.

The system should therefore be described accurately as an academic and decision-support demonstration. The outcome labels explain a software result for a limited marker catalogue. They must not be translated into a diagnosis or treatment recommendation.

## 5.4 Recommendations

The following recommendations are made for future work.

### 5.4.1 Scientific Recommendations

1. Establish an independent scientific-review panel for every rule before approval and activation.
2. Document a scientific review protocol, including evidence level, review date, applicable population, parasite genetic context, and limitations.
3. Consult current authoritative sources before enabling or revising a rule.
4. Add markers and multi-marker conditions only after defined and independently reviewed evidence is available.
5. Do not present a marker match as susceptibility or resistance until clinical or laboratory validation supports that interpretation.

### 5.4.2 Technical Recommendations

1. Add an independent approver role so that a rule cannot be submitted and approved by the same person.
2. Add formal change requests and review comments to the catalogue.
3. Add structured export or report functionality for authorised research users.
4. Add optional integration with laboratory or genomic imports only after strict validation and security review.
5. Add monitoring for database failures, application errors, repeated access failures, and rule changes.
6. Strengthen automated tests for concurrent rule activation, revision rollback, and large assessment histories.

### 5.4.3 Usability Recommendations

1. Conduct a usability evaluation with the intended research and administrative users.
2. Test the interface on smaller screens and assistive technologies.
3. Improve the explanation of marker, locus, and haplotype terminology.
4. Add visible help text distinguishing known calls from missing and uncertain states.
5. Provide exportable evidence summaries in a format suitable for academic review.

### 5.4.4 Privacy and Deployment Recommendations

1. Use pseudonymous identifiers in all operational records and prohibit direct identifiers in notes.
2. Perform a privacy impact assessment before collection of real laboratory or patient-associated data.
3. Deploy only on an approved server with HTTPS, strong credentials, encrypted database access, controlled backups, and monitored logs.
4. Define access, retention, deletion, incident-response, and data-sharing policies.
5. Obtain institutional and ethics approval before extending the project to live research or clinical settings.

### 5.4.5 Validation Recommendations

1. Compare the application with an independent laboratory or molecular reference dataset before any clinical claim is considered.
2. Define separate validation populations and avoid using the development data for final performance estimation.
3. Report sensitivity, specificity, negative predictive value, positive predictive value, or other measures only when the reference standard and study design support those estimates.
4. Include parasite genetic background and laboratory-method context if a later system attempts to model phenotypic or treatment response.
5. Repeat external and usability evaluations after substantial rule or interface changes.

## 5.5 Final Remarks

This project demonstrates that a transparent rule catalogue and deterministic assessment workflow can be implemented with modern web technologies while clearly stating the limits of the result. The main contribution is an auditable software process: it records marker calls, exact rules, evidence sources, review state, outcome, and historical versions in a user-owned, database-backed application.

The application provides a foundation for responsible future development. Expansion beyond the current research scope requires scientific, ethical, technical, and regulatory work that is outside the implementation and validation achieved in this study.

# REFERENCES

Ashley, E. A., Dhorda, M., Fairhurst, R. M., Amaratunga, C., Lim, P., Suon, S., Sreng, S., Anderson, J. M., Mao, S., Sam, B., Sopha, C., Chuor, C. M., Nguon, C., Sovann, Y., Pukrittayakamee, S., Jittamala, P., Chotivanich, K., Chutasmit, K., Suchatsoowong, T., ... Dondorp, A. M. (2014). Spread of artemisinin resistance in *Plasmodium falciparum* malaria. *The New England Journal of Medicine, 371*(5), 411–423. https://doi.org/10.1056/NEJMoa1314981

Bamikole, O. J., Fayehun, A. F., Uthman, Y. A., Salako, I. A., Adedeji, B. A., Olufeagba, M. B., & Amodu, O. K. (2025). Molecular surveillance of antimalarial drug resistance genes in Nigeria: A systematic review and roadmap to malaria elimination. *BMC Medical Genomics, 18*(1), 195. https://doi.org/10.1186/s12920-025-02246-w

Dondorp, A. M., Nosten, F., Yi, P., Das, D., Phyo, A. P., Tarning, J., Lwin, K. M., Ariey, F., Hanpithakpong, W., Lee, S. J., Ringwald, P., Silamut, K., Imwong, M., Chotivanich, K., Lim, P., Herdman, T., An, S. S., Yeung, S., Singhasivanon, P., ... White, N. J. (2009). Artemisinin resistance in *Plasmodium falciparum* malaria. *The New England Journal of Medicine, 361*(5), 455–467. https://doi.org/10.1056/NEJMoa0808859

Laravel. (n.d.). *Laravel 13.x documentation*. https://laravel.com/docs/13.x

Livewire. (n.d.). *Livewire documentation*. https://livewire.laravel.com/docs

Malaria Genomic Epidemiology Network (MalariaGEN). (2025). Pf8: An open dataset of *Plasmodium falciparum* genome variation in 33,325 worldwide samples. *Wellcome Open Research, 10*, 325. https://doi.org/10.12688/wellcomeopenres.24031.1

Miotto, O., Almagro-Garcia, J., Manske, M., MacInnis, B., Campino, S., Rockett, K. A., Amaratunga, C., Lim, P., Suon, S., Sreng, S., Anderson, J. M., Duong, S., Nguon, C., Chuor, C. M., Saunders, D., Se, Y., Lon, C., Fukuda, M. M., Amenga-Etego, L., ... Kwiatkowski, D. P. (2013). Multiple populations of artemisinin-resistant *Plasmodium falciparum* in Cambodia. *Nature Genetics, 45*(6), 648–655. https://doi.org/10.1038/ng.2624

Sutton, R. T., Pincock, D., Baumgart, D. C., Sadowski, D. C., Fedorak, R. N., & Kroeker, K. I. (2020). An overview of clinical decision support systems: Benefits, risks, and strategies for success. *npj Digital Medicine, 3*, Article 17. https://doi.org/10.1038/s41746-020-0221-y

World Health Organization. (2025). *World malaria report 2025*. https://www.who.int/teams/global-malaria-programme/reports/world-malaria-report-2025

World Health Organization. (n.d.). *Compendium of molecular markers for antimalarial drug resistance: Results*. https://www.who.int/tools/compendium-of-molecular-markers-for-antimalarial-drug-resistance/results
