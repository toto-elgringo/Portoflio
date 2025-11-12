/**
 * CERTIFICATIONS & DIPLÔMES - PORTFOLIO JAVASCRIPT
 * Gestion des interactions, filtres et animations
 */

// Configuration et variables globales
const CONFIG = {
    ANIMATION_DURATION: 300,
    FADE_DELAY: 100,
    MODAL_TRANSITION: 250
};

// État de l'application
const appState = {
    currentFilter: 'all',
    isModalOpen: false,
    certifications: []
};

// Données détaillées des certifications pour le modal
const certificationsData = {
    'master-info': {
        title: 'Master en Informatique',
        institution: 'Université de Sciences',
        year: '2023',
        category: 'Diplôme',
        grade: 'Mention Très Bien',
        duration: '2 ans',
        description: 'Spécialisation en développement web et intelligence artificielle avec un focus sur les technologies modernes et l\'innovation.',
        details: [
            'Développement d\'applications web full-stack',
            'Intelligence artificielle et machine learning',
            'Gestion de projets informatiques',
            'Architectures distribuées et cloud computing',
            'Sécurité informatique et cybersécurité'
        ],
        skills: ['JavaScript', 'Python', 'React', 'Node.js', 'AI/ML', 'Cloud Computing'],
        credentialId: 'UNI-2023-MST-001',
        verificationUrl: '#'
    },
    'google-cloud': {
        title: 'Google Cloud Professional',
        institution: 'Google Cloud',
        year: '2024',
        category: 'Certification',
        grade: 'Validé',
        duration: 'Permanent',
        description: 'Certification professionnelle démontrant l\'expertise dans la conception et la gestion d\'architectures cloud sur Google Cloud Platform.',
        details: [
            'Architecture de solutions cloud scalables',
            'Gestion des services Google Cloud',
            'Sécurité et conformité cloud',
            'Optimisation des coûts et performances',
            'Migration vers le cloud'
        ],
        skills: ['GCP', 'Kubernetes', 'BigQuery', 'Cloud Security', 'DevOps'],
        credentialId: 'GCP-2024-PRO-456',
        verificationUrl: 'https://cloud.google.com/certification/verify'
    },
    'azure-fundamentals': {
        title: 'Microsoft Azure Fundamentals',
        institution: 'Microsoft Learn',
        year: '2023',
        category: 'Formation',
        grade: 'Certifié',
        duration: '40h',
        description: 'Formation complète couvrant les concepts fondamentaux du cloud computing et des services Microsoft Azure.',
        details: [
            'Concepts de base du cloud computing',
            'Services principaux Azure',
            'Solutions Azure et outils de gestion',
            'Fonctionnalités de sécurité générale',
            'Fonctionnalités d\'identité, de gouvernance'
        ],
        skills: ['Azure', 'Cloud Computing', 'Identity Management', 'Security'],
        credentialId: 'AZ-900-2023-789',
        verificationUrl: 'https://docs.microsoft.com/en-us/learn/certifications/'
    },
    'aws-solutions': {
        title: 'AWS Solutions Architect',
        institution: 'Amazon Web Services',
        year: '2023',
        category: 'Certification',
        grade: 'Associate',
        duration: '3 ans',
        description: 'Certification validant les compétences en conception d\'architectures distribuées évolutives sur AWS.',
        details: [
            'Conception d\'architectures résilientes',
            'Définition de solutions haute performance',
            'Spécification de designs sécurisés',
            'Conception d\'architectures optimisées en coûts',
            'Définition d\'architectures opérationnellement excellentes'
        ],
        skills: ['AWS', 'EC2', 'S3', 'Lambda', 'CloudFormation', 'Architecture'],
        credentialId: 'AWS-SAA-2023-123',
        verificationUrl: 'https://aws.amazon.com/certification/verify/'
    },
    'licence-info': {
        title: 'Licence Informatique',
        institution: 'École Supérieure de Technologie',
        year: '2021',
        category: 'Diplôme',
        grade: 'Mention Bien',
        duration: '3 ans',
        description: 'Formation complète en informatique couvrant la programmation, les systèmes et les réseaux.',
        details: [
            'Programmation orientée objet',
            'Structures de données et algorithmes',
            'Systèmes d\'exploitation et réseaux',
            'Bases de données relationnelles',
            'Développement web et mobile'
        ],
        skills: ['Java', 'C++', 'SQL', 'Linux', 'HTML/CSS', 'Network'],
        credentialId: 'EST-2021-LIC-001',
        verificationUrl: '#'
    },
    'react-advanced': {
        title: 'React Advanced Patterns',
        institution: 'Frontend Masters',
        year: '2024',
        category: 'Formation',
        grade: 'Complétée',
        duration: '25h',
        description: 'Formation avancée sur les patterns React modernes et les techniques d\'optimisation pour applications complexes.',
        details: [
            'Patterns de composition avancés',
            'Optimisation des performances React',
            'State management avec Context et Reducers',
            'Hooks personnalisés et patterns',
            'Testing et debugging avancé'
        ],
        skills: ['React', 'TypeScript', 'Performance', 'Testing', 'Hooks'],
        credentialId: 'FM-2024-REACT-789',
        verificationUrl: 'https://frontendmasters.com/certificates/'
    }
};

// Initialisation de l'application
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

function initializeApp() {
    setupEventListeners();
    initializeCertifications();
    animateOnLoad();
    updateStatistics();
}

// Configuration des écouteurs d'événements
function setupEventListeners() {
    // Filtres de navigation
    const filterButtons = document.querySelectorAll('.filter-btn');
    filterButtons.forEach(btn => {
        btn.addEventListener('click', handleFilterChange);
    });

    // Fermeture du modal
    const modalOverlay = document.getElementById('modalOverlay');
    modalOverlay.addEventListener('click', function(e) {
        if (e.target === modalOverlay) {
            closeCertificationModal();
        }
    });

    // Échappement pour fermer le modal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && appState.isModalOpen) {
            closeCertificationModal();
        }
    });

    // Scroll smooth pour les ancres
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// Initialisation des certifications
function initializeCertifications() {
    const cards = document.querySelectorAll('.certification-card');
    appState.certifications = Array.from(cards).map(card => ({
        element: card,
        category: card.dataset.category,
        year: parseInt(card.dataset.year)
    }));
}

// Gestion du changement de filtre
function handleFilterChange(e) {
    const button = e.currentTarget;
    const filter = button.dataset.filter;
    
    // Mise à jour de l'état des boutons
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    button.classList.add('active');
    
    // Application du filtre
    appState.currentFilter = filter;
    filterCertifications(filter);
    updateStatistics();
}

// Filtrage des certifications avec animation
function filterCertifications(filter) {
    const cards = appState.certifications;
    
    cards.forEach((cert, index) => {
        const shouldShow = filter === 'all' || cert.category === filter;
        
        setTimeout(() => {
            if (shouldShow) {
                cert.element.classList.remove('hidden');
                cert.element.classList.add('visible');
                cert.element.style.display = 'block';
            } else {
                cert.element.classList.remove('visible');
                cert.element.classList.add('hidden');
                setTimeout(() => {
                    if (cert.element.classList.contains('hidden')) {
                        cert.element.style.display = 'none';
                    }
                }, CONFIG.ANIMATION_DURATION);
            }
        }, index * 50); // Animation échelonnée
    });
}

// Mise à jour des statistiques
function updateStatistics() {
    const visibleCerts = appState.certifications.filter(cert => 
        appState.currentFilter === 'all' || cert.category === appState.currentFilter
    );
    
    const stats = {
        total: appState.certifications.length,
        diplomes: appState.certifications.filter(c => c.category === 'diplomes').length,
        certifications: appState.certifications.filter(c => c.category === 'certifications').length,
        formations: appState.certifications.filter(c => c.category === 'formations').length
    };
    
    // Animation des compteurs
    Object.keys(stats).forEach(key => {
        const element = document.getElementById(key === 'total' ? 'totalCertifications' : key);
        if (element) {
            animateCounter(element, stats[key]);
        }
    });
}

// Animation des compteurs
function animateCounter(element, targetValue) {
    const startValue = parseInt(element.textContent) || 0;
    const duration = 1000;
    const startTime = performance.now();
    
    function updateCounter(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        
        // Fonction d'easing
        const easedProgress = 1 - Math.pow(1 - progress, 3);
        const currentValue = Math.round(startValue + (targetValue - startValue) * easedProgress);
        
        element.textContent = currentValue;
        
        if (progress < 1) {
            requestAnimationFrame(updateCounter);
        }
    }
    
    requestAnimationFrame(updateCounter);
}

// Ouverture du modal de certification
function openCertificationModal(certificationId) {
    const data = certificationsData[certificationId];
    if (!data) {
        console.error('Certification data not found:', certificationId);
        return;
    }
    
    const modal = document.getElementById('modalOverlay');
    const titleElement = document.getElementById('modalTitle');
    const bodyElement = document.getElementById('modalBody');
    
    titleElement.textContent = data.title;
    
    // Construction du contenu du modal
    bodyElement.innerHTML = `
        <div class="modal-certification-details">
            <div class="modal-header-info">
<div class="modal-meta">
                    <span class="modal-category">${data.category}</span>
                    <span class="modal-year">${data.year}</span>
                </div>
            </div>
            
            <div class="modal-description">
                <h3>Description</h3>
                <p>${(data.description||'').replace(/\n/g,'<br>')}</p>
            </div>
            
            <div class="modal-details">
                <h3>Compétences acquises</h3>
                <ul class="details-list">
                    ${data.details.map(detail => `<li>${detail}</li>`).join('')}
                </ul>
            </div>
            
            <div class="modal-skills">
                <h3>Technologies & Outils</h3>
                <div class="skills-tags">
                    ${data.skills.map(skill => `<span class="skill-tag">${skill}</span>`).join('')}
                </div>
            </div>
                ${data.verificationUrl !== '#' ? `
                <div class="credential-item">
                    <a href="${(()=>{try{return new URL(data.verificationUrl, window.location.href).href}catch(e){return data.verificationUrl||'#'}})()}" target="_blank" class="verification-link">
                        <i class="fas fa-external-link-alt"></i>
                        Vérifier la certification
                    </a>
                </div>
                ` : ''}
            </div>
        </div>
    `;
    
    // Ajout des styles pour le modal
    const modalStyles = `
        <style>
        .modal-certification-details {
            color: #333;
        }
        .modal-header-info {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }
        .modal-institution {
            font-size: 1.1rem;
            color: #666;
        }
        .modal-meta {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
        }
        .modal-category {
            background: #f0f0f0;
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        .modal-year {
            font-size: 1.2rem;
            font-weight: 700;
            color: #000;
        }
        .modal-description, .modal-details, .modal-skills {
            margin-bottom: 2rem;
        }
        .modal-description h3, .modal-details h3, .modal-skills h3 {
            margin-bottom: 1rem;
            font-size: 1.2rem;
            color: #000;
            font-weight: 600;
        }
        .details-list {
            list-style: none;
            padding: 0;
        }
        .details-list li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #f5f5f5;
            position: relative;
            padding-left: 1.5rem;
        }
        .details-list li::before {
            content: '▪';
            position: absolute;
            left: 0;
            color: #666;
            font-weight: bold;
        }
        .skills-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .skill-tag {
            background: #000;
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .modal-credentials {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 12px;
            border: 1px solid #eee;
        }
        .credential-item {
            margin-bottom: 0.75rem;
            font-size: 0.95rem;
        }
        .credential-item:last-child {
            margin-bottom: 0;
        }
        .verification-link {
            color: #000;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }
        .verification-link:hover {
            color: #666;
            transform: translateX(3px);
        }
        @media (max-width: 768px) {
            .modal-header-info {
                flex-direction: column;
                gap: 1rem;
            }
            .modal-meta {
                align-items: flex-start;
            }
        }
        </style>
    `;
    
    // Injection des styles dans le head si pas déjà présent
    if (!document.getElementById('modal-styles')) {
        const styleElement = document.createElement('div');
        styleElement.id = 'modal-styles';
        styleElement.innerHTML = modalStyles;
        document.head.appendChild(styleElement);
    }
    
    // Affichage du modal avec animation
    modal.classList.add('active');
    appState.isModalOpen = true;
    document.body.style.overflow = 'hidden';
}

// Fermeture du modal
function closeCertificationModal() {
    const modal = document.getElementById('modalOverlay');
    modal.classList.remove('active');
    appState.isModalOpen = false;
    document.body.style.overflow = '';
}

// Animations au chargement de la page
function animateOnLoad() {
    // Animation des éléments avec un délai progressif
    const elementsToAnimate = [
        ...document.querySelectorAll('.certification-card'),
        ...document.querySelectorAll('.stat-item')
    ];
    
    elementsToAnimate.forEach((element, index) => {
        setTimeout(() => {
            element.classList.add('fade-in');
        }, index * CONFIG.FADE_DELAY);
    });
}

// Utilitaire pour debouncer les événements
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Gestion du resize pour optimiser les performances
window.addEventListener('resize', debounce(() => {
    // Recalcul de la grille si nécessaire
    updateStatistics();
}, 250));

// Fonctions utilitaires pour l'accessibilité
function setupAccessibility() {
    // Support clavier pour les filtres
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.click();
            }
        });
    });
    
    // Support clavier pour les cartes
    document.querySelectorAll('.view-btn').forEach(btn => {
        btn.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.click();
            }
        });
    });
}

// Initialisation de l'accessibilité
document.addEventListener('DOMContentLoaded', setupAccessibility);

// Exposition des fonctions globales nécessaires
window.openCertificationModal = openCertificationModal;
window.closeCertificationModal = closeCertificationModal;

// Service Worker pour le cache (optionnel)
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
        navigator.serviceWorker.register('/sw.js')
            .then(function(registration) {
                console.log('SW registered: ', registration);
            })
            .catch(function(registrationError) {
                console.log('SW registration failed: ', registrationError);
            });
    });
}