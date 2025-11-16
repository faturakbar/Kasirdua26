class AutoLock {
    constructor(timeout = 30000) { // 30 detik = 30000 ms
        this.timeout = timeout;
        this.timer = null;
        this.locked = false;
        this.warningTime = 10000; // 10 detik sebelum lock
        this.warningTimer = null;
        
        this.init();
    }

    init() {
        this.resetTimer();
        
        const events = ['mousemove', 'keypress', 'click', 'scroll', 'touchstart', 'keydown'];
        events.forEach(event => {
            document.addEventListener(event, () => this.resetTimer());
        });

        setInterval(() => this.checkLockStatus(), 5000);
    }

    resetTimer() {
        if (this.locked) return;
        
        clearTimeout(this.timer);
        clearTimeout(this.warningTimer);
        this.hideWarning();
        
        this.timer = setTimeout(() => this.lockScreen(), this.timeout);
        this.warningTimer = setTimeout(() => this.showWarning(), this.timeout - this.warningTime);
    }

    showWarning() {
        const notification = document.getElementById('lockNotification');
        const countdown = document.getElementById('lockCountdown');
        let timeLeft = this.warningTime / 1000;
        
        if (notification) {
            notification.style.display = 'block';
            countdown.textContent = timeLeft;
            
            const countdownInterval = setInterval(() => {
                timeLeft--;
                countdown.textContent = timeLeft;
                
                if (timeLeft <= 0) {
                    clearInterval(countdownInterval);
                }
            }, 1000);
        }
    }

    hideWarning() {
        const notification = document.getElementById('lockNotification');
        if (notification) {
            notification.style.display = 'none';
        }
    }

    lockScreen() {
        if (this.locked) return;
        
        this.locked = true;
        this.hideWarning();
        
        const loadingOverlay = document.getElementById('loadingOverlay');
        if (loadingOverlay) {
            loadingOverlay.style.display = 'flex';
        }
        
        const currentUrl = window.location.href;
        
        setTimeout(() => {
            window.location.href = `${baseUrl}auth/lock_screen?redirect=${encodeURIComponent(currentUrl)}`;
        }, 500);
    }

    async checkLockStatus() {
        try {
            const response = await fetch(`${baseUrl}auth/check_lock_status`);
            const data = await response.json();
            
            if (data.locked && !this.locked) {
                this.locked = true;
                const currentUrl = window.location.href;
                window.location.href = `${baseUrl}auth/lock_screen?redirect=${encodeURIComponent(currentUrl)}`;
            }
        } catch (error) {
            console.log('Error checking lock status:', error);
        }
    }
}

// Inisialisasi
document.addEventListener('DOMContentLoaded', function() {
    if (typeof baseUrl === 'undefined') {
        window.baseUrl = window.location.origin + '/';
    }
    
    // 30 detik = 30000 ms
    window.autoLock = new AutoLock(30000);
});