pipeline {
    agent any
    environment {
        AWS_REGION  = 'us-west-2'
        AWS_ACCOUNT = '224399155273'
        ECR_REPO    = 'php-app'
        ECR_URI     = "${AWS_ACCOUNT}.dkr.ecr.${AWS_REGION}.amazonaws.com/${ECR_REPO}"
        IMAGE_TAG   = "${BUILD_NUMBER}"
        NAMESPACE   = 'php-app'
        CLUSTER     = 'capstone'
    }
    stages {
        stage('Checkout') {
            steps {
                git branch: 'main', url: 'https://github.com/arunsthomas11/php-capstone.git'
            }
        }
        stage('Build Image') {
            steps {
                sh 'docker build -t ${ECR_REPO}:${IMAGE_TAG} .'
                sh 'docker tag ${ECR_REPO}:${IMAGE_TAG} ${ECR_URI}:${IMAGE_TAG}'
            }
        }
        stage('ECR Login & Push') {
            steps {
                withCredentials([[$class: 'AmazonWebServicesCredentialsBinding', credentialsId: 'aws-creds']]) {
                    sh '''
                      aws ecr get-login-password --region ${AWS_REGION} | \
                        docker login --username AWS --password-stdin ${AWS_ACCOUNT}.dkr.ecr.${AWS_REGION}.amazonaws.com
                      docker push ${ECR_URI}:${IMAGE_TAG}
                    '''
                }
            }
        }
        stage('Deploy with Helm') {
            steps {
                withCredentials([[$class: 'AmazonWebServicesCredentialsBinding', credentialsId: 'aws-creds'],
                                 string(credentialsId: 'db-password', variable: 'DB_PASS'),
                                 string(credentialsId: 'db-root-password', variable: 'DB_ROOT_PASS')]) {
                    sh '''
                      export KUBECONFIG=$WORKSPACE/kubeconfig
                      aws eks update-kubeconfig --name ${CLUSTER} --region ${AWS_REGION}
                      helm upgrade --install php-app helm/php-app \
                        --namespace ${NAMESPACE} --create-namespace \
                        --set image.repository=${ECR_URI} \
                        --set-string image.tag=${IMAGE_TAG} \
                        --set-string mysql.password=${DB_PASS} \
                        --set-string mysql.rootPassword=${DB_ROOT_PASS} \
                        --wait --timeout 8m
                      kubectl get pods,svc,pvc -n ${NAMESPACE}
                    '''
                }
            }
        }
    }
    post {
        success { echo "Deployed build ${BUILD_NUMBER} to Kubernetes" }
        failure { echo "Pipeline failed" }
    }
}
