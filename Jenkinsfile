pipeline{
agent any
stages{
stage('Checkout'){steps{checkout scm}}
stage('Build'){steps{sh 'docker build -t employee-app:v1 app'}}
stage('Push'){steps{echo 'Push image'}}
stage('Deploy'){steps{sh 'kubectl apply -f k8s/'}}
}
}