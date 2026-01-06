@extends('dashboard.layouts.app')

@section('content')
    <div class="about-container">
        <!-- Creator Section -->
        <div class="creator-section">
            <div class="creator-card">
                <div class="creator-image-wrapper">
                    <div class="creator-glow"></div>
                    <img src="{{asset('img/kent.jpg')}}" alt="Kent - Creator" class="creator-image">
                </div>
                <h1 class="creator-name">KENT</h1>
                <p class="creator-title">Full Stack Developer & Creator</p>
                
                <div class="social-links">
                    <a href="https://github.com/copalkent" target="_blank" class="social-link" title="GitHub">
                        <i class="fab fa-github"></i>
                    </a>
                    <a href="https://facebook.com/kentlouise01" target="_blank" class="social-link" title="Facebook">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="mailto:kentdonal14344@gmail.com" class="social-link" title="Email">
                        <i class="fas fa-envelope"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- About Project Section -->
        <div class="about-content">
            <div class="about-section">
                <div class="section-icon">🚀</div>
                <h2>About This Project</h2>
                <p>Team Alulur Tinigom Payment Tracker is a modern, full-featured payment management system built with PHP and MySQL. Designed with a futuristic cosmic interface, it provides an intuitive way to track daily contributions, manage team members, and visualize payment statistics.</p>
            </div>
            
            <div class="about-section">
                <div class="section-icon">✨</div>
                <h2>Key Features</h2>
                <div class="features-grid">
                    <div class="feature-item">
                        <i class="fas fa-chart-line"></i>
                        <h3>Real-time Tracking</h3>
                        <p>Monitor payment status in real-time with instant updates</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-trophy"></i>
                        <h3>Ranking System</h3>
                        <p>View top contributors with gold, silver, and bronze rankings</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-chart-pie"></i>
                        <h3>Analytics & Reports</h3>
                        <p>Comprehensive reports and payment statistics</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-mobile-alt"></i>
                        <h3>Responsive Design</h3>
                        <p>Works perfectly on all devices and screen sizes</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-shield-alt"></i>
                        <h3>Admin Controls</h3>
                        <p>Secure admin panel for member management</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-palette"></i>
                        <h3>Modern UI</h3>
                        <p>Stunning glassmorphism design with neon accents</p>
                    </div>
                </div>
            </div>
            
            <div class="about-section">
                <div class="section-icon">🛠️</div>
                <h2>Technologies Used</h2>
                <div class="tech-stack">
                    <span class="tech-badge">PHP</span>
                    <span class="tech-badge">MySQL</span>
                    <span class="tech-badge">HTML5</span>
                    <span class="tech-badge">CSS3</span>
                    <span class="tech-badge">JavaScript</span>
                    <span class="tech-badge">Responsive Design</span>
                </div>
            </div>
            
            <div class="about-section">
                <div class="section-icon">📖</div>
                <h2>How to Use</h2>
                <div class="usage-steps">
                    <div class="step">
                        <div class="step-number">1</div>
                        <div class="step-content">
                            <h3>View Dashboard</h3>
                            <p>Check the payment rankings and see who's paid today</p>
                        </div>
                    </div>
                    <div class="step">
                        <div class="step-number">2</div>
                        <div class="step-content">
                            <h3>Admin Login</h3>
                            <p>Access admin controls to manage members and payments</p>
                        </div>
                    </div>
                    <div class="step">
                        <div class="step-number">3</div>
                        <div class="step-content">
                            <h3>Update Status</h3>
                            <p>Mark members as paid and track contributions daily</p>
                        </div>
                    </div>
                    <div class="step">
                        <div class="step-number">4</div>
                        <div class="step-content">
                            <h3>View Reports</h3>
                            <p>Analyze statistics and export payment history</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="about-section">
                <div class="section-icon">💬</div>
                <h2>Get in Touch</h2>
                <p>Have questions, suggestions, or want to collaborate? Feel free to reach out through any of the social links above. I'm always open to feedback and new ideas!</p>
                <div class="contact-buttons">
                    <a href="mailto:your.email@example.com" class="btn contact-btn">
                        <i class="fas fa-envelope"></i> Send Email
                    </a>
                    <a href="https://github.com/yourusername" target="_blank" class="btn contact-btn">
                        <i class="fab fa-github"></i> View on GitHub
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="about-footer">
            <p>© 2024 Team Alulur Tinigom Payment Tracker</p>
            <p>Crafted with 💜 by <strong>KENT</strong></p>
        </div>
    </div>
@endsection