# DORA delivery metrics

This document defines the four software delivery metrics requested for the Abellana portfolio. Measure the production application over time and use the results to guide team improvement.

DORA's current research describes a five-metric model that adds deployment rework rate. This page documents the four requested metrics. See [DORA's metrics guide](https://dora.dev/guides/dora-metrics/) and [history of the metrics](https://dora.dev/insights/dora-metrics-history/) for current definitions and context.

## The four metrics

| Metric | What it measures | Practical calculation |
| --- | --- | --- |
| Deployment frequency | How often application changes reach production. | Count successful production deployments in a consistent reporting period, such as a week or month. Preview deployments do not count. |
| Change lead time | The elapsed time from a change being committed to version control until it is successfully running in production. | For each production change, subtract its commit timestamp from the successful production deployment timestamp. Report the distribution over a consistent period, such as the median and 75th percentile. |
| Change fail rate | The share of production deployments that require immediate intervention because of a failure. | `production deployments requiring a rollback, hotfix, or other urgent remediation ÷ total production deployments × 100`. Define the incident window and apply it consistently. |
| Failed deployment recovery time | How long it takes to restore service after a production deployment causes a failure requiring intervention. | For each qualifying failure, measure elapsed time from the recorded start of production impact to service restoration. Record whether the timestamps use impact start or detection time and keep that convention consistent. |

## Measurement for this portfolio

- Scope records to the Vercel Production environment for this portfolio. Exclude preview deployments and failed build attempts that never reached production.
- Use Vercel production deployment events for deployment frequency and successful deployment timestamps.
- Join production deployment records to Git commit timestamps to calculate change lead time.
- Keep a lightweight incident record for production failures, their affected deployment, remediation, and service-restored timestamp. Use it to calculate change fail rate and failed deployment recovery time.
- Store a deployment identifier and commit SHA with each event so records can be checked against GitHub and Vercel.
- Report trends for this application over time. DORA recommends using these measures for continuous improvement at the application or service level, not to rank or compare individuals.

## Current data status

This file defines measurement conventions only. It does not claim measured values. The repository does not currently contain a complete historical production-deployment and incident dataset, so populate a baseline only after those events have been collected and reviewed.

## References

- [DORA's software delivery performance metrics](https://dora.dev/guides/dora-metrics/)
- [A history of DORA's software delivery metrics](https://dora.dev/insights/dora-metrics-history/)
- [DORA's 2024 Accelerate State of DevOps report](https://dora.dev/research/2024/dora-report/2024-dora-accelerate-state-of-devops-report.pdf)
