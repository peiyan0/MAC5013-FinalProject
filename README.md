# MAC5013 Cloud Computing — Final Project Evidence Pack

- **Student:** How Pei Yan (`22001515`)
- **Parameters:** `d = 5` | Peak concurrency `N = 90` users | Monthly budget cap `B = USD 125.00/month`
- **Target Region:** `us-east-1` (US East — N. Virginia)

## Quick Navigation

- **Interactive Image Gallery (GitHub Pages / local):** [index.html](index.html) — searchable grid of all 70 PNGs with lightbox zoom (`←`/`→`/`Esc`)
- **Markdown Image Index:** [evidence_pack/INDEX.md](evidence_pack/INDEX.md) — collapsible thumbnail tables grouped by stage
- **Final Report:** [22001515_How_MAC5013_FinalProject.md](22001515_How_MAC5013_FinalProject.md)
- **Architecture Progression:** [0-start.png](evidence_pack/architecture/0-start.png) → [1-baseline.png](evidence_pack/architecture/1-baseline.png) → [2-revised.png](evidence_pack/architecture/2-revised.png)

## Requirement / Evidence Jump Table

| Area | Screenshots | Raw Artifacts | Code / Config |
| --- | --- | --- | --- |
| **Stage 1** Capstone & App | [capstone-submission.png](evidence_pack/stage-1/capstone-submission.png) | — | [org_php/](evidence_pack/stage-1/org_php/) · [revised_php/](evidence_pack/stage-1/revised_php/) |
| **P1** Latency / Error / Throughput | [s2-loadtest-screenshots/](evidence_pack/stage-2/performance/s2-loadtest-screenshots/) · [s3-loadtest-screenshots/](evidence_pack/stage-3/performance/s3-loadtest-screenshots/) | [summary_baseline.txt](evidence_pack/stage-2/performance/s2_raw_results/summary_baseline.txt) · [summary_revised.txt](evidence_pack/stage-3/performance/s3_raw_results/summary_revised.txt) | [s2_baseline_loadtest.js](evidence_pack/stage-2/performance/s2_baseline_loadtest.js) · [s3_baseline_loadtest.js](evidence_pack/stage-3/performance/s3_baseline_loadtest.js) |
| **P2** Scale-Out Time | [asg-activity.png](evidence_pack/stage-3/performance/s3-loadtest-screenshots/asg-activity.png) · [asg-cpu-scaling.png](evidence_pack/stage-3/revision/s3-revision-screenshots/asg-cpu-scaling.png) · [db-target-alarm-high.png](evidence_pack/stage-3/performance/s3-loadtest-screenshots/db-target-alarm-high.png) | — | [web-tier-revised.yaml](evidence_pack/stage-3/revision/web-tier-revised.yaml) |
| **P3** RDS CPU / Read IOPS | [db-cw-cpu-conn.png](evidence_pack/stage-3/performance/s3-loadtest-screenshots/db-cw-cpu-conn.png) · [db-cw-readiops.png](evidence_pack/stage-3/performance/s3-loadtest-screenshots/db-cw-readiops.png) | — | [revised_php/query2.php](evidence_pack/stage-1/revised_php/query2.php) |
| **C1** Monthly Cost | [s2-baseline-aws-calc.png](evidence_pack/stage-2/cost/s2-aws-calc-screenshots/s2-baseline-aws-calc.png) · [s3-revised-aws-calc.png](evidence_pack/stage-3/cost/s3-aws-calc-screenshots/s3-revised-aws-calc.png) | [stage-2-baseline.csv](evidence_pack/stage-2/cost/s2-aws-calc/stage-2-baseline.csv) · [stage-3-revised.csv](evidence_pack/stage-3/cost/s3-aws-calc/stage-3-revised.csv) | [s2 link](evidence_pack/stage-2/cost/s2-aws-calc/pricing_calc_link.txt) · [s3 link](evidence_pack/stage-3/cost/s3-aws-calc/pricing_calc_link.txt) |
| **K** Compliance / Hardening | [s2-baseline-audit-screenshots/](evidence_pack/stage-2/compliance/s2-baseline-audit-screenshots/) · [s3-revision-screenshots/](evidence_pack/stage-3/revision/s3-revision-screenshots/) | [gen_ai_usage.txt](evidence_pack/gen_ai_usage.txt) | [web-tier-revised.yaml](evidence_pack/stage-3/revision/web-tier-revised.yaml) |

## Repository Structure

```text
.
├── 22001515_How_MAC5013_FinalProject.md   # Consolidated final project report
├── index.html                             # Interactive GitHub Pages evidence gallery (all 70 PNGs)
├── README.md                              # Reproducible deployment & verification guide
└── evidence_pack/
    ├── INDEX.md                           # Collapsible markdown gallery of all 70 PNGs
    ├── gen_ai_usage.txt                   # Generative AI usage declaration
    ├── architecture/                      # 0-start.png, 1-baseline.png, 2-revised.png
    ├── stage-1/
    │   ├── org_php/                       # Original provided PHP application
    │   ├── revised_php/                   # Revised PHP app (APCu cache + persistent mysqli)
    │   └── capstone-submission.png
    ├── stage-2/                           # Baseline measurements (P, C, K)
    │   ├── compliance/s2-baseline-audit-screenshots/
    │   ├── cost/
    │   │   ├── s2-aws-calc/               # Pricing Calculator link, CSV, JSON, PDF
    │   │   └── s2-aws-calc-screenshots/
    │   └── performance/
    │       ├── s2_baseline_loadtest.js
    │       ├── s2-loadtest-screenshots/
    │       └── s2_raw_results/            # Raw POST /query2.php baseline k6 results
    └── stage-3/                           # Revised architecture & re-measurements
        ├── cost/
        │   ├── s3-aws-calc/               # Pricing Calculator link, CSV, JSON, PDF
        │   └── s3-aws-calc-screenshots/
        ├── performance/
        │   ├── s3_baseline_loadtest.js
        │   ├── s3-loadtest-screenshots/
        │   └── s3_raw_results/            # Raw POST /query2.php revised k6 results
        └── revision/
            ├── web-tier-revised.yaml      # CloudFormation template (LT + ASG + CPU policy)
            └── s3-revision-screenshots/
```

## Key Results Summary

| Metric / Requirement | Stage 2 Baseline | Stage 3 Revised | Target |
| --- | --- | --- | --- |
| **P1** p95 latency (`POST /query2.php`, 90 VUs, 10m) | `2,723.49 ms` | **`3.69 ms`** | `≤ 800 ms` |
| **P1** HTTP error rate | `63.19%` | **`0.00%`** | `< 1%` |
| **P1** Throughput | `38.03 req/s` | **`89.57 req/s`** | — |
| **P2** Scale-out time (`AlarmHigh` → ready) | Static | **`2m 05s` (launch) / `2m 10s` (alarm)** | `≤ 5 min` |
| **P3** RDS CPU under peak load | Not captured | **`4.04%–5.54%`** | Reduced DB load |
| **C1** Monthly cost (`us-east-1`, 730 hr) | `$88.95/mo` | **`$110.65/mo` live** (`$120.65/mo` incl. DND WAF) | `≤ $125.00/mo` |

## Reproducible Deployment Instructions

### 1. Deploy the Revised Web Tier (CloudFormation)

Ensure the baseline VPC, private subnets, `Web-SG`, `Inventory-App-Role` instance profile, and ALB Target Group (`countries-tg`) exist in `us-east-1`, then deploy:

```bash
aws cloudformation deploy \
  --template-file evidence_pack/stage-3/revision/web-tier-revised.yaml \
  --stack-name web-tier-revised \
  --region us-east-1 \
  --parameter-overrides \
    ProjectTag=MAC5013-Countries-Portal \
    OwnerTag=HowPeiYan-22001515 \
    EnvironmentTag=Production \
    InstanceType=t3.small \
    TargetGroupArn=<YOUR_COUNTRIES_TG_ARN>
```

### 2. Deploy the Revised PHP Application

Copy the three updated PHP files from `evidence_pack/stage-1/revised_php/` (`get-parameters.php`, `population.php`, `query2.php`) into `/var/www/html/` on the web tier (or bake them into your Golden AMI before launching the stack):

- `get-parameters.php`: caches DB endpoint & Secrets Manager credentials in APCu (`db_creds`, TTL `300 s`).
- `population.php`: uses persistent `mysqli` connections (`'p:' . $ep`).
- `query2.php`: caches full POST responses in APCu (`q2_<selection>`, TTL `300 s`).

> **Security note:** Remove the inherited `error_log('Settings are: ... ' . $pw);` line in `get-parameters.php` before production use.

### 3. Re-Run the Load Test (k6)

From a separate `t3.micro` load-generator instance in `us-east-1`:

```bash
k6 run --summary-export=summary_revised.json evidence_pack/stage-3/performance/s3_baseline_loadtest.js
```

## AWS Pricing Calculator Links

- **Stage 2 Baseline (`$88.95/mo`):** https://calculator.aws/#/estimate?id=132f3dfc744a6584671747760e260000dc80f659
- **Stage 3 Revised (`$120.65/mo` incl. DND WAF):** https://calculator.aws/#/estimate?id=9a31231432a55ae5935bf5a37a6052cdbbce9f3d
