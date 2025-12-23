// ===== API CONFIGURATION =====
const API_CONFIG = {
    BASE_URL: 'https://overexpansively-unwooed-serafina.ngrok-free.dev',
    ENDPOINTS: {
        START_CHAT: '/api/live-chat/start',
        SEND_MESSAGE: '/api/live-chat/send-message',
        GET_MESSAGES: '/api/live-chat/messages'
    }
};

// ===== PAGE LOAD SEQUENCE - COORDINATED TIMING =====
let pageLoaded = false;
let animationsReady = false;

// Fix viewport height for mobile browsers
function setViewportHeight() {
    let vh = window.innerHeight * 0.01;
    document.documentElement.style.setProperty('--vh', `${vh}px`);
}

setViewportHeight();
window.addEventListener('resize', setViewportHeight);
window.addEventListener('orientationchange', setViewportHeight);

// Coordinated page load sequence
window.addEventListener('load', function() {
    setTimeout(function() {
        const overlay = document.querySelector('.loading-overlay');
        if (overlay) {
            overlay.style.display = 'none';
        }
        pageLoaded = true;
        
        const firstSlide = document.querySelector('.slide.active');
        if (firstSlide) {
            firstSlide.setAttribute('data-loaded', 'true');
        }
    }, 500);

    setTimeout(function() {
        initializeHeroAnimations();
        animationsReady = true;
    }, 800);

    setTimeout(() => {
        if (slides.length > 1) {
            setInterval(autoSlide, 5000);
        }
    }, 3000);
});

function initializeHeroAnimations() {
    const socialLinks = document.querySelector('.social-links');
    const firstSlide = document.querySelector('.slide.active');
    
    if (socialLinks) {
        socialLinks.style.opacity = '1';
        socialLinks.style.visibility = 'visible';
        socialLinks.style.animation = 'fadeInRight 0.8s ease-out forwards';
    }
    
    if (firstSlide) {
        const slideContent = firstSlide.querySelector('.slide-content');
        if (slideContent) {
            slideContent.style.opacity = '1';
            slideContent.style.transform = 'translateY(0)';
        }
    }
}

// ===== HEADER MANAGEMENT =====
const headerLogo = document.querySelector('.header-logo');
const independentLogo = document.querySelector('.independent-logo');
const heroSection = document.querySelector('.hero-slider');
const header = document.querySelector('header');

function initializeHeaderState() {
    if (!heroSection) return;
    
    const heroHeight = heroSection.offsetHeight;
    const scrollPosition = window.scrollY;
    const pastHero = scrollPosition > heroHeight - 100;
    
    if (headerLogo) {
        if (pastHero) {
            headerLogo.classList.add('visible');
        } else {
            headerLogo.classList.remove('visible');
        }
    }
    
    if (header) {
        if (scrollPosition > 100) {
            header.classList.add('header-visible');
        }
    }
}

window.addEventListener('load', function() {
    setTimeout(initializeHeaderState, 100);
});

if (independentLogo && heroSection) {
    const heroObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && entry.intersectionRatio > 0.1) {
                independentLogo.classList.add('is-visible');
            } else {
                independentLogo.classList.remove('is-visible');
            }
        });
    }, { 
        threshold: [0, 0.1, 0.25, 0.5, 0.75, 1],
        rootMargin: '0px'
    });

    window.addEventListener('load', function() {
        setTimeout(() => {
            heroObserver.observe(heroSection);
        }, 200);
    });
}

function toggleHeaderLogo() {
    if (!heroSection || !pageLoaded) return;

    const heroHeight = heroSection.offsetHeight;
    const scrollPosition = window.scrollY;
    const pastHero = scrollPosition > heroHeight - 100;

    if (headerLogo) {
        if (pastHero) {
            headerLogo.classList.add('visible');
        } else {
            headerLogo.classList.remove('visible');
        }
    }
}

let lastScrollTop = 0;
let scrollTimeout;

window.addEventListener('scroll', function() {
    if (scrollTimeout) {
        clearTimeout(scrollTimeout);
    }
    
    scrollTimeout = setTimeout(function() {
        if (!pageLoaded) return;
        
        const st = window.pageYOffset || document.documentElement.scrollTop;
        
        toggleHeaderLogo();
        
        if (st > lastScrollTop && st > 100) {
            header.classList.remove('header-visible');
            header.classList.add('header-hidden');
        } else {
            header.classList.remove('header-hidden');
            header.classList.add('header-visible');
        }
        lastScrollTop = st <= 0 ? 0 : st;
    }, 10);
});

// ===== HERO SLIDER =====
let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.slider-dot');

function changeSlide(index) {
    if (!animationsReady) return;
    
    slides[currentSlide].classList.remove('active', 'animate');
    dots[currentSlide].classList.remove('active');

    if (index < 0) {
        currentSlide = slides.length - 1;
    } else if (index >= slides.length) {
        currentSlide = 0;
    } else {
        currentSlide = index;
    }

    slides[currentSlide].classList.add('active');
    dots[currentSlide].classList.add('active');
    
    const isFirstLoadOfSlide = !slides[currentSlide].getAttribute('data-loaded');
    
    if (isFirstLoadOfSlide) {
        slides[currentSlide].setAttribute('data-loaded', 'true');
    }
    
    setTimeout(() => {
        slides[currentSlide].classList.add('animate');
        triggerSideAnimations();
    }, 50);
}

function triggerSideAnimations() {
    const socialLinks = document.querySelector('.social-links');

    if (socialLinks) {
        socialLinks.style.animation = 'none';
        void socialLinks.offsetWidth;
        socialLinks.style.animation = 'fadeInRight 0.8s ease-out forwards';
    }
}

function autoSlide() {
    if (!animationsReady) return;
    let next = (currentSlide + 1) % slides.length;
    changeSlide(next);
}

// ===== MOBILE MENU =====
function toggleMenu() {
    const navMenu = document.getElementById('navMenu');
    const navDropdown = document.querySelector('.nav-dropdown');
    const isActive = navMenu.classList.contains('active');
    
    navMenu.classList.toggle('active');
    
    if (!isActive && navDropdown) {
        navDropdown.classList.remove('active');
    }
}

const dropdownToggle = document.querySelector('.dropdown-toggle');
const navDropdown = document.querySelector('.nav-dropdown');

if (dropdownToggle && navDropdown) {
    // Desktop: hover behavior
    if (window.innerWidth > 768) {
        // This is handled by CSS :hover
    }
    
    // Mobile: Also use hover (mouseenter/mouseleave)
    navDropdown.addEventListener('mouseenter', function() {
        if (window.innerWidth <= 768) {
            navDropdown.classList.add('active');
        }
    });
    
    navDropdown.addEventListener('mouseleave', function() {
        if (window.innerWidth <= 768) {
            navDropdown.classList.remove('active');
        }
    });
    
    // Keep click as backup for touch devices
    dropdownToggle.addEventListener('click', function(e) {
        e.preventDefault();
        
        if (window.innerWidth <= 768) {
            e.stopPropagation();
            navDropdown.classList.toggle('active');
        }
    });

    const dropdownLinks = document.querySelectorAll('nav .dropdown-menu a');
    dropdownLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                setTimeout(() => {
                    navDropdown.classList.remove('active');
                    document.getElementById('navMenu').classList.remove('active');
                }, 100);
            }
        });
    });

    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 768) {
            if (navDropdown && !navDropdown.contains(e.target)) {
                navDropdown.classList.remove('active');
            }
        }
    });

    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            navDropdown.classList.remove('active');
        }
    });
}

document.querySelectorAll('.nav-center a:not(.dropdown-toggle)').forEach(link => {
    link.addEventListener('click', function() {
        if (window.innerWidth <= 768) {
            document.getElementById('navMenu').classList.remove('active');
            if (navDropdown) {
                navDropdown.classList.remove('active');
            }
        }
    });
});

// ===== SMOOTH SCROLLING =====
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            const navMenu = document.getElementById('navMenu');
            if (navMenu) {
                navMenu.classList.remove('active');
            }
        }
    });
});

// ===== COUNTER ANIMATIONS =====
function animateCounter(element, target) {
    let current = 0;
    const increment = target / 100;
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            element.textContent = target.toLocaleString() + '+';
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(current).toLocaleString();
        }
    }, 20);
}

function animateCounterWithDecimal(element, target, suffix) {
    let current = 0;
    const increment = target / 100;
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            element.textContent = '2.5' + suffix + '+';
            clearInterval(timer);
        } else {
            const displayValue = (current / 1000000).toFixed(1);
            element.textContent = displayValue + suffix;
        }
    }, 20);
}

const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const statItems = document.querySelectorAll('.about-stats-container .stat-item h2');
            if (statItems.length >= 4) {
                animateCounter(statItems[0], 59000);
                animateCounterWithDecimal(statItems[1], 2500000, 'M');
                animateCounter(statItems[2], 255);
                animateCounter(statItems[3], 115);
            }
            counterObserver.disconnect();
        }
    });
}, {
    threshold: 0.2
});

const aboutSection = document.querySelector('.about-section');
if (aboutSection) {
    counterObserver.observe(aboutSection);
}

// ===== SWIPER =====
if (document.querySelector('.services-swiper')) {
    const swiperServices = new Swiper('.services-swiper', {
        loop: true,
        spaceBetween: 32,
        slidesPerView: 'auto',
        grabCursor: true,
        speed: 600,
        centeredSlides: false,
        
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        breakpoints: {
            320: { slidesPerView: 1, spaceBetween: 10 },
            640: { slidesPerView: '1.5', spaceBetween: 24 },
            1024: { slidesPerView: 'auto', spaceBetween: 32 }
        }
    });
}

// ===== PARTNERS MARQUEE =====
const partnerTracks = document.querySelectorAll('.partners__content');
partnerTracks.forEach(track => {
    const cards = [...track.children];
    for (const card of cards) {
        track.appendChild(card.cloneNode(true));
    }
});

// ===== EXPO SECTION =====
let currentExpoBg = 0;
const expoBgSlides = document.querySelectorAll('.expo-background .bg-slide');

function changeExpoBg() {
    if (expoBgSlides.length > 0) {
        expoBgSlides[currentExpoBg].classList.remove('active');
        currentExpoBg = (currentExpoBg + 1) % expoBgSlides.length;
        expoBgSlides[currentExpoBg].classList.add('active');
    }
}

if (expoBgSlides.length > 1) {
    setInterval(changeExpoBg, 4000);
}

document.querySelectorAll('.learn-more-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        window.location.href = 'assets/Extra HTMLs/serviceslearnmore.html';
    });
});

// ===== LIVE CHAT STATE =====
window.liveChatState = {
    sessionId: null,
    chatId: null,
    isLiveChatActive: false,
    lastMessageId: 0,
    pollInterval: null
};

// ===== CHATBOT INITIALIZATION =====
window.addEventListener('load', function() {
    console.log('🤖 Initializing chatbot...');
    setTimeout(function() {
        initializeChatbot();
    }, 100);
});

function initializeChatbot() {
    const chatbotState = {
        isOpen: false,
        messageCount: 0,
        userHasInteracted: false,
        conversationStage: 'initial',
    };

    const chatButton = document.getElementById('chatButton');
    const chatWindow = document.getElementById('chatWindow');
    const minimizeBtn = document.getElementById('minimizeBtn');
    const chatMessages = document.getElementById('chatMessages');
    const chatInput = document.getElementById('chatInput');
    const sendButton = document.getElementById('sendButton');
    const quickActions = document.getElementById('quickActions');
    const notificationBadge = document.getElementById('notificationBadge');
    const contactModal = document.getElementById('contactModal');
    const contactModalClose = document.getElementById('contactModalClose');

    if (!chatButton || !chatWindow) {
        console.error('❌ Chat elements not found!');
        return;
    }

    // Bot Responses
    const botResponses = {
        greetings: [
            "Hello! 👋 How can I help you today?",
            "Hi there! Welcome to Engineers Vlogs!",
            "Hey! Great to see you! How can I assist you?"
        ],
        services: {
            message: "We offer:\n\n🤖 Robotics Training\n💻 STEAM Education\n📹 Engineering Media\n💻 Software Training\n🏗️ Civil Engineering\n📱 Digital Marketing"
        },
        contact: {
            message: "📧 Email: info.engineersvlogs@gmail.com\n📍 Location: Bafal, Kathmandu",
            showContactOptions: true
        },
        default: [
            "Let me connect you with our team for detailed information! 😊",
            "Would you like to chat with our team directly?",
            "Our team would be the best resource. Shall I connect you?"
        ]
    };

    // Toggle Chat
    function toggleChat() {
        chatbotState.isOpen = !chatbotState.isOpen;
        chatWindow.classList.toggle('active');
        chatButton.classList.toggle('active');
        notificationBadge.classList.add('hidden');
        
        if (chatbotState.isOpen) {
            chatInput.focus();
        }
    }

    // Send Message
    function sendMessage() {
        const message = chatInput.value.trim();
        if (!message) return;

        addMessage(message, 'user');
        chatInput.value = '';
        
        if (chatbotState.messageCount === 0) {
            quickActions.classList.add('hidden');
        }
        
        chatbotState.messageCount++;
    }

    // Add Message
    function addMessage(text, sender = 'bot', options = {}) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${sender}-message`;
        
        if (options.messageId) {
            messageDiv.setAttribute('data-message-id', options.messageId);
        }
        
        const time = new Date().toLocaleTimeString('en-US', { 
            hour: 'numeric', 
            minute: '2-digit',
            hour12: true 
        });
        
        if (sender === 'bot' || sender === 'admin') {
            messageDiv.innerHTML = `
                <div class="message-avatar">
                    <img src="assets/images/white bg (1).svg" alt="Bot">
                </div>
                <div class="message-content">
                    <div class="message-bubble">
                        <p>${text.replace(/\n/g, '</p><p>')}</p>
                    </div>
                    <span class="message-time">${time}</span>
                </div>
            `;
        } else {
            messageDiv.innerHTML = `
                <div class="message-avatar">
                    <svg viewBox="0 0 24 24" fill="white">
                        <path d="M12 12C14.21 12 16 10.21 16 8C16 5.79 14.21 4 12 4C9.79 4 8 5.79 8 8C8 10.21 9.79 12 12 12ZM12 14C9.33 14 4 15.34 4 18V20H20V18C20 15.34 14.67 14 12 14Z"/>
                    </svg>
                </div>
                <div class="message-content">
                    <div class="message-bubble">
                        <p>${text}</p>
                    </div>
                    <span class="message-time">${time}</span>
                </div>
            `;
        }
        
        chatMessages.appendChild(messageDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
        
        // Send to backend if live chat active
        if (sender === 'user' && window.liveChatState.isLiveChatActive && !options.skipApiCall) {
            sendLiveChatMessage(text);
        } else if (sender === 'user' && !window.liveChatState.isLiveChatActive && !options.skipApiCall) {
            setTimeout(() => {
                processUserMessage(text);
            }, 1000);
        }
        
        if (options.showContactOptions) {
            setTimeout(() => addContactOptionsMessage(), 500);
        }
    }

    function addContactOptionsMessage() {
        const messageDiv = document.createElement('div');
        messageDiv.className = 'message bot-message';
        messageDiv.innerHTML = `
            <div class="message-avatar">
                <img src="assets/images/white bg (1).svg" alt="Bot">
            </div>
            <div class="message-content">
                <div class="message-bubble">
                    <div class="contact-options-msg">
                        <button class="contact-btn whatsapp" onclick="window.open('https://wa.me/9779864215769', '_blank')">
                            <i class="ri-whatsapp-line"></i><span>WhatsApp</span>
                        </button>
                        <a href="mailto:info.engineersvlogs@gmail.com" class="contact-btn email">
                            <i class="ri-mail-line"></i><span>Email</span>
                        </a>
                        <button class="contact-btn live-chat" onclick="window.initiateLiveChatGlobal()">
                            <i class="ri-customer-service-2-line"></i><span>Live Chat</span>
                        </button>
                    </div>
                </div>
            </div>
        `;
        chatMessages.appendChild(messageDiv);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function processUserMessage(message) {
        const lower = message.toLowerCase();
        
        if (/(hi|hello|hey)/i.test(lower)) {
            addMessage(botResponses.greetings[0]);
        } else if (/(service|offer)/i.test(lower)) {
            addMessage(botResponses.services.message);
        } else if (/(contact|email|location|okay|ok)/i.test(lower)) {
            addMessage(botResponses.contact.message, 'bot', { showContactOptions: true });
        } else {
            addMessage(botResponses.default[0]);
        }
    }

    // Event Listeners
    chatButton.addEventListener('click', toggleChat);
    if (minimizeBtn) minimizeBtn.addEventListener('click', toggleChat);
    if (sendButton) sendButton.addEventListener('click', sendMessage);
    
    if (chatInput) {
        chatInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });
    }

    document.querySelectorAll('.quick-action-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const action = this.getAttribute('data-action');
            addMessage(`Tell me about ${action}`, 'user');
        });
    });

    if (contactModalClose) {
        contactModalClose.addEventListener('click', () => contactModal.classList.remove('active'));
    }

    setTimeout(() => {
        addMessage("👋 Welcome to Engineers Vlogs! How can I assist you today?");
    }, 500);

    // Store functions globally
    window.chatFunctions = { addMessage };
}

// ===== LIVE CHAT FUNCTIONS =====
async function initiateLiveChat() {
    const chatMessages = document.getElementById('chatMessages');
    
    window.chatFunctions.addMessage("Connecting to live chat... 📡", 'bot');
    
    const userInfo = await getUserInfoEnhanced();
    
    try {
        const response = await fetch(`${API_CONFIG.BASE_URL}${API_CONFIG.ENDPOINTS.START_CHAT}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'ngrok-skip-browser-warning': 'true'  // ← Important for ngrok!
            },
            body: JSON.stringify(userInfo)
        });

        const data = await response.json();
        
        if (data.status === 'success') {
            window.liveChatState.sessionId = data.session_id;
            window.liveChatState.chatId = data.chat_id;
            window.liveChatState.isLiveChatActive = true;
            
            localStorage.setItem('liveChatSessionId', data.session_id);
            localStorage.setItem('liveChatId', data.chat_id);
            
            await loadChatMessages();
            
            window.chatFunctions.addMessage("✅ Connected! Our team will respond shortly. 💬", 'bot');
            
            startMessagePolling();
            
            console.log('✅ Live chat connected!', data);
        } else {
            throw new Error(data.message || 'Failed to start chat');
        }
    } catch (error) {
        window.chatFunctions.addMessage("❌ Failed to connect. Please try email/WhatsApp.", 'bot');
        console.error('Live chat error:', error);
    }
}

async function loadChatMessages() {
    if (!window.liveChatState.sessionId) return;
    
    try {
        const response = await fetch(`${API_CONFIG.BASE_URL}${API_CONFIG.ENDPOINTS.GET_MESSAGES}/${window.liveChatState.sessionId}`, {
            headers: {
                'Accept': 'application/json',
                'ngrok-skip-browser-warning': 'true'  // ← Important for ngrok!
            }
        });
        
        if (!response.ok) {
            console.log('⚠️ Session not found, clearing...');
            localStorage.removeItem('liveChatSessionId');
            localStorage.removeItem('liveChatId');
            window.liveChatState.sessionId = null;
            window.liveChatState.chatId = null;
            window.liveChatState.isLiveChatActive = false;
            return;
        }
        
        const data = await response.json();
        
        if (data.status === 'success' && data.messages.length > 0) {
            data.messages.forEach(msg => {
                window.chatFunctions.addMessage(msg.message, msg.sender, { skipApiCall: true, messageId: msg.id });
                window.liveChatState.lastMessageId = Math.max(window.liveChatState.lastMessageId, msg.id);
            });
        }
    } catch (error) {
        console.error('Error loading messages:', error);
        localStorage.removeItem('liveChatSessionId');
        localStorage.removeItem('liveChatId');
        window.liveChatState.sessionId = null;
        window.liveChatState.isLiveChatActive = false;
    }
}

async function sendLiveChatMessage(message) {
    if (!window.liveChatState.sessionId || !window.liveChatState.isLiveChatActive) {
        return false;
    }
    
    try {
        const response = await fetch(`${API_CONFIG.BASE_URL}${API_CONFIG.ENDPOINTS.SEND_MESSAGE}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'ngrok-skip-browser-warning': 'true'  // ← Important for ngrok!
            },
            body: JSON.stringify({
                session_id: window.liveChatState.sessionId,
                message: message,
                sender: 'user'
            })
        });

        const data = await response.json();
        
        if (data.status === 'success') {
            console.log('✅ Message sent successfully');
            return true;
        } else {
            console.error('❌ Failed to send message:', data.message);
            return false;
        }
    } catch (error) {
        console.error('Error sending message:', error);
        return false;
    }
}

function startMessagePolling() {
    if (window.liveChatState.pollInterval) {
        clearInterval(window.liveChatState.pollInterval);
    }
    
    window.liveChatState.pollInterval = setInterval(async () => {
        if (!window.liveChatState.sessionId || !window.liveChatState.isLiveChatActive) {
            clearInterval(window.liveChatState.pollInterval);
            return;
        }
        
        try {
            const response = await fetch(`${API_CONFIG.BASE_URL}${API_CONFIG.ENDPOINTS.GET_MESSAGES}/${window.liveChatState.sessionId}`, {
                headers: {
                    'Accept': 'application/json',
                    'ngrok-skip-browser-warning': 'true'  // ← Important for ngrok!
                }
            });
            
            const data = await response.json();
            
            if (data.status === 'success' && data.messages.length > 0) {
                const newMessages = data.messages.filter(msg => msg.id > window.liveChatState.lastMessageId);
                
                newMessages.forEach(msg => {
                    if (msg.sender === 'admin') {
                        window.chatFunctions.addMessage(msg.message, 'admin', { skipApiCall: true, messageId: msg.id });
                        
                        const notificationBadge = document.getElementById('notificationBadge');
                        if (notificationBadge) {
                            notificationBadge.classList.remove('hidden');
                        }
                    }
                    window.liveChatState.lastMessageId = Math.max(window.liveChatState.lastMessageId, msg.id);
                });
            }
        } catch (error) {
            console.error('Polling error:', error);
        }
    }, 2000); // Poll every 2 seconds
}

// Check for existing session
// Check for existing session
window.addEventListener('load', function() {
    setTimeout(async () => {
        const savedSessionId = localStorage.getItem('liveChatSessionId');
        const savedChatId = localStorage.getItem('liveChatId');
        
        if (savedSessionId && savedChatId) {
            try {
                const response = await fetch(`${API_CONFIG.BASE_URL}${API_CONFIG.ENDPOINTS.GET_MESSAGES}/${savedSessionId}`, {
                    headers: {
                        'Accept': 'application/json',
                        'ngrok-skip-browser-warning': 'true'  // ← Important for ngrok!
                    }
                });
                
                if (response.ok) {
                    window.liveChatState.sessionId = savedSessionId;
                    window.liveChatState.chatId = savedChatId;
                    window.liveChatState.isLiveChatActive = true;
                    
                    await loadChatMessages();
                    startMessagePolling();
                    console.log('✅ Reconnected to existing session');
                } else {
                    console.log('⚠️ Previous session invalid, cleared');
                    localStorage.removeItem('liveChatSessionId');
                    localStorage.removeItem('liveChatId');
                }
            } catch (error) {
                console.log('⚠️ Could not verify session, cleared');
                localStorage.removeItem('liveChatSessionId');
                localStorage.removeItem('liveChatId');
            }
        }
    }, 1500);
});

// Global function
window.initiateLiveChatGlobal = initiateLiveChat;

// ===== ENHANCED USER INFO COLLECTION =====

async function getUserInfoEnhanced() {
    const userInfo = {
        user_name: 'Guest User',
        user_email: null,
        user_photo: null,
        user_location: null,
        browser_info: null
    };

    // Try to get location (with timeout)
    try {
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 3000); // 3 second timeout
        
        const locationResponse = await fetch('https://ipapi.co/json/', {
            signal: controller.signal
        });
        clearTimeout(timeoutId);
        
        const locationData = await locationResponse.json();
        userInfo.user_location = `${locationData.city}, ${locationData.country_name}`;
    } catch (e) {
        console.log('Location not available:', e.message);
        userInfo.user_location = 'Unknown';
    }

    // Get browser info
    const userAgent = navigator.userAgent;
    let browserName = 'Unknown';
    let osName = 'Unknown';

    // Detect browser
    if (userAgent.indexOf('Firefox') > -1) {
        browserName = 'Firefox';
    } else if (userAgent.indexOf('Chrome') > -1) {
        browserName = 'Chrome';
    } else if (userAgent.indexOf('Safari') > -1) {
        browserName = 'Safari';
    } else if (userAgent.indexOf('Edge') > -1) {
        browserName = 'Edge';
    }

    // Detect OS
    if (userAgent.indexOf('Win') > -1) osName = 'Windows';
    else if (userAgent.indexOf('Mac') > -1) osName = 'MacOS';
    else if (userAgent.indexOf('Linux') > -1) osName = 'Linux';
    else if (userAgent.indexOf('Android') > -1) osName = 'Android';
    else if (userAgent.indexOf('iOS') > -1) osName = 'iOS';

    userInfo.browser_info = `${browserName} on ${osName}`;

    return userInfo;
}

// Clear session button
const clearSessionBtn = document.getElementById('clearSessionBtn');
if (clearSessionBtn) {
    clearSessionBtn.addEventListener('click', () => {
        localStorage.removeItem('liveChatSessionId');
        localStorage.removeItem('liveChatId');
        window.liveChatState.sessionId = null;
        window.liveChatState.chatId = null;
        window.liveChatState.isLiveChatActive = false;
        chatMessages.innerHTML = '';
        addMessage("Chat cleared! Start a new conversation. 👋");
        console.log('✅ Chat session cleared manually');
    });
}