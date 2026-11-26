# CI/CD Workflow: GitHub → Jenkins → ECR → Helm → Kubernetes → Prometheus → Grafana

1. **GitHub** – Holds app code (`app/`), `Dockerfile`, `Jenkinsfile`, Helm chart (`helm/php-app`). A push to `main` triggers Jenkins (webhook or SCM polling).
2. **Jenkins (CI)** – Checks out the repo, builds the PHP image, tags it with `BUILD_NUMBER`, logs in to ECR using `aws ecr get-login-password`, and pushes the image.
3. **Amazon ECR** – Stores versioned images (`<account>.dkr.ecr.<region>.amazonaws.com/php-app:<build>`).
4. **Helm (CD)** – Jenkins runs `helm upgrade --install` with `image.tag=<build>`; DB passwords come from Jenkins credentials, never from Git.
5. **Kubernetes** – Helm creates: PHP Deployment + Service, MySQL Deployment + Service, PVC (data persistence), Secret (DB credentials), ConfigMap (DB host = MySQL Service name, DB name, app env). PHP connects to MySQL via the Service DNS name `<release>-mysql`.
6. **Prometheus** – Installed with `kube-prometheus-stack`; scrapes node-exporter, kubelet/cAdvisor and kube-state-metrics.
7. **Grafana** – Reads Prometheus as datasource; the dashboard (`monitoring/capstone-dashboard.json`) shows node CPU/memory and pod CPU/memory.

Rollback: `helm rollback php-app <revision>`.
