<!-- <p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT). -->

HEARTBEAT – AI-driven facial emotion recognition adaptive multimedia emotional support web platform
HEARTBEAT is an AI-powered web application designed to detect facial emotions in real time and provide adaptive multimedia recommendations to improve emotional well-being. The system integrates computer vision, deep learning (CNN), and intelligent recommendation algorithms to detect user emotions and suggest suitable music, videos, and stories.
The goal of the system is to create a digital emotional support platform that helps users regulate emotions through personalized multimedia therapy.
The project combines Laravel (backend), Python AI microservices, MySQL database, and modern web technologies to deliver a scalable and secure emotional support ecosystem. 

________________________________________
Features
Real-Time Emotion Detection
The system detects facial emotions using a Convolutional Neural Network (CNN) trained on the FER2013 dataset.
Emotion-Based Multimedia Recommendation
The platform recommends:
•	Music
•	Videos
•	Stories
based on the detected emotional state.
Secure Digital Diary
Users can write personal diary entries protected with a 4-digit PIN authentication system.
Emotional Recovery Monitoring
The system evaluates emotional improvement after multimedia interaction.
AI Conversational Support
If emotional improvement is not detected, an AI chatbot support system is activated to provide additional emotional assistance.
Administrative Analytics Dashboard
Administrators can monitor:
•	Emotional trends
•	Recovery rates
•	System usage statistics
•	User management
•	Multimedia content management
________________________________________
System Architecture
The system follows a microservice-based architecture combined with MVC design principles.
User Interface (HTML / CSS / JavaScript)
            │
            ▼
Laravel Backend (MVC Architecture)
            │
            ▼
Python AI Microservice (CNN Emotion Detection)
            │
            ▼
MySQL Database
Workflow
1.	User accesses the system and activates the emotion detection feature.
2.	The webcam captures the user’s facial image.
3.	The image is sent to the Python AI microservice.
4.	The CNN model predicts the user's emotion.
5.	The Laravel backend retrieves emotion-based multimedia content.
6.	The recommended content is displayed to the user.
________________________________________
Technology Stack
Frontend
•	HTML
•	CSS
•	JavaScript
•	Bootstrap
•	Blade Templates
Backend
•	Laravel (PHP Framework)
Artificial Intelligence
•	Python
•	TensorFlow / Keras
•	Convolutional Neural Network (CNN)
Database
•	MySQL
Development Tools
•	Visual Studio Code
•	GitHub
•	Flask API
________________________________________
Emotion Detection Model
The emotion detection module uses a Convolutional Neural Network (CNN) trained with the FER2013 dataset.
Detected Emotions
•	Angry
•	Disgust
•	Fear
•	Happy
•	Sad
•	Surprise
•	Neutral
Model Performance
Model Version	Validation Accuracy
Baseline CNN	60.99%
Improved CNN	70.39%
The improved CNN architecture includes:
•	Batch Normalization
•	Dropout Regularization
•	Learning Rate Scheduling
•	Early Stopping
These improvements increased model generalization and reduced overfitting. 

________________________________________
Project Modules
The system consists of the following modules:
1.	User Authentication Module
2.	Emotion Detection Module
3.	Multimedia Recommendation Module
4.	Diary Management Module
5.	Emotional Recovery Monitoring Module
6.	AI Chat Support Module
7.	Admin Management Module
8.	Analytics Reporting Module
________________________________________
Security Features
The system implements several security mechanisms to protect user data.
•	Password hashing using bcrypt
•	Role-based authentication
•	PIN-protected diary access
•	Secure API communication
•	Restricted admin access to personal diary data
These mechanisms ensure the ethical and secure handling of sensitive emotional information. 

________________________________________
Testing
Multiple testing strategies were applied to ensure system reliability.
Testing Methods
•	Unit Testing
•	Integration Testing
•	System Testing
•	Security Testing
•	Performance Testing
•	Usability Testing
•	CNN Model Validation
System Performance
Emotion detection response time:
Response time ≈ 504 ms
The system demonstrated stable integration between the Laravel backend, Python AI service, and MySQL database. 

________________________________________
Future Enhancements
Future improvements of the system may include:
•	Transfer learning models such as ResNet or EfficientNet
•	Video-based emotion recognition
•	Mobile application development
•	Voice emotion recognition
•	Hybrid recommendation algorithms
•	Integration with streaming platforms
________________________________________
Conclusion
The HEARTBEAT system demonstrates how artificial intelligence and full-stack web technologies can be integrated to support emotional well-being.
By combining real-time emotion recognition, adaptive multimedia recommendation, emotional recovery monitoring, and AI conversational support, the platform provides a comprehensive digital emotional support environment.
The system successfully bridges the gap between affective computing research and practical multimedia platforms.

