pipeline {
    agent any

    stages {
        stage('Pull Source Code') {
            steps {
                git branch: 'master', url: 'https://github.com/Rugaba1/Devopsshared.git'
            }
        }

        stage('Testing') {
            steps {
                echo "Testing the module files..."
            }
        }

        stage('Build') {
            steps {
                echo "Building module..."
            }
        }
    }

    post {
        success {
            echo "Pipeline executed successfully!"
        }
    }
}
