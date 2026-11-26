# PHP 3-Tier App – End-to-End CI/CD on AWS

## 1. Prerequisites
- AWS account, EKS (or any k8s) cluster, `kubectl`, `helm`, `aws cli`
- Jenkins server with Docker, AWS CLI, kubectl, helm installed; `jenkins` user in `docker` group

## 2. Create ECR repo
```bash
aws ecr create-repository --repository-name php-app --region us-west-2
```

## 3. Jenkins setup
Plugins: Git, Pipeline, Credentials Binding, AWS Credentials.
Credentials (Manage Jenkins → Credentials):
- `aws-creds` (AWS access key/secret)
- `kubeconfig` (Secret file)
- `db-password`, `db-root-password` (Secret text)

Create a Pipeline job → "Pipeline script from SCM" → this repo. Edit the `<placeholders>` in `Jenkinsfile`.

## 4. Local chart test (optional)
```bash
helm lint helm/php-app
helm template php-app helm/php-app | less
```

## 5. Monitoring
```bash
helm repo add prometheus-community https://prometheus-community.github.io/helm-charts
helm repo update
helm install monitoring prometheus-community/kube-prometheus-stack -n monitoring --create-namespace

kubectl create configmap capstone-dashboard -n monitoring --from-file=monitoring/capstone-dashboard.json
kubectl label configmap capstone-dashboard -n monitoring grafana_dashboard=1

kubectl port-forward -n monitoring svc/monitoring-grafana 3000:80
# user: admin | pass: kubectl get secret -n monitoring monitoring-grafana -o jsonpath="{.data.admin-password}" | base64 -d
```

## 6. Validation commands
```bash
kubectl get pods,svc,pvc -n php-app
kubectl get svc php-app-web -n php-app        # open EXTERNAL-IP in browser
kubectl delete pod -l app=php-app-mysql -n php-app   # visit counter must survive
```
