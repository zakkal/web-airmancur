// ================================
// SIMPLE AUTO SEQUENCE - CLIENT SIDE
// ================================
// Pure JavaScript implementation
// No backend dependency, works directly with ESP32
// Version: 1.1 - Fixed isRunning not reset bug

class AutoSequencer {
    constructor() {
        this.isRunning = false;
        this.currentShow = 0;
        this.shows = [
            { name: 'Show 1', duration: 191000, audio: 'show1Audio', esp32: '/start1' }, // 3:11
            { name: 'Show 2', duration: 189000, audio: 'show2Audio', esp32: '/start2' }, // 3:09
            { name: 'Show 3', duration: 165000, audio: 'show3Audio', esp32: '/start3' }, // 2:45
            { name: 'Show 4', duration: 178000, audio: 'show4Audio', esp32: '/start4' }, // 2:58
            { name: 'Show 5', duration: 169000, audio: 'show5Audio', esp32: '/start5' }, // 2:49 KERONCONG KEMAYORAN
            { name: 'Show 6', duration: 192000, audio: 'show6Audio', esp32: '/start6' }  // 3:12 JANGER BALI
        ];
        this.pauseDuration = 3000; // 3 seconds
        this.esp32Ip = '192.168.43.51';
        this.debugMode = true; // Enable detailed logging
    }

    start() {
        if (this.isRunning) {
            console.warn('⚠️ Sequence already running!');
            alert('⚠️ Auto-Sequence sedang berjalan! Tunggu sampai selesai atau stop dulu.');
            return;
        }

        console.log('🎬 Starting Auto-Sequence (6 shows)');
        console.log('📋 Shows:', this.shows.map(s => s.name).join(' → '));
        
        this.isRunning = true;
        this.currentShow = 0;
        this.updateStatus('Starting sequence...', 'playing');
        this.playNextShow();
    }

    stop() {
        console.log('⏹️ Stopping Auto-Sequence');
        this.isRunning = false;
        this.currentShow = 0;
        this.updateStatus('Stopped', 'stopped');
        this.stopAll();
    }

    stopAll() {
        console.log('🛑 Stopping ALL audio and ESP32...');
        
        // Stop all audio - FORCE STOP (all 6 shows)
        const audios = ['show1Audio', 'show2Audio', 'show3Audio', 'show4Audio', 'show5Audio', 'show6Audio'];
        audios.forEach(id => {
            const audio = document.getElementById(id);
            if (audio) {
                audio.pause();
                audio.currentTime = 0;
                audio.load(); // Force reset
                console.log(`  ⏹️ Stopped: ${id}`);
            } else {
                console.warn(`  ⚠️ Audio not found: ${id}`);
            }
        });

        // Stop ESP32
        fetch(`http://${this.esp32Ip}/stop`, { mode: 'no-cors' })
            .then(() => console.log('  ✅ ESP32 stopped'))
            .catch(() => console.error('  ❌ ESP32 stop failed'));
    }

    playNextShow() {
        if (!this.isRunning) {
            console.log('⏸️ Sequence not running, stopping...');
            return;
        }

        if (this.currentShow >= this.shows.length) {
            console.log('✅ ========== Auto-Sequence COMPLETE! ==========');
            console.log('🔄 Resetting state for next run...');
            
            // ✅ CRITICAL FIX: Reset ALL state variables
            this.isRunning = false;
            this.currentShow = 0;
            
            this.updateStatus('Sequence Complete! ✅', 'success');
            this.stopAll(); // Stop semua audio & ESP32
            
            console.log('✅ State reset complete. Ready for next sequence.');
            return;
        }

        const show = this.shows[this.currentShow];
        console.log(`\n========== PLAYING: ${show.name} (${this.currentShow + 1}/6) ==========`);
        this.updateStatus(`Playing ${show.name} (${this.currentShow + 1}/6)`, 'playing');

        // Stop all FIRST
        this.stopAll();

        // Small delay to ensure clean state
        setTimeout(() => {
            // Start ESP32 choreography
            console.log(`📡 Starting ESP32: http://${this.esp32Ip}${show.esp32}`);
            fetch(`http://${this.esp32Ip}${show.esp32}`, { mode: 'no-cors' })
                .then(() => console.log(`✅ ${show.name} ESP32 started`))
                .catch(err => console.error(`❌ ${show.name} ESP32 failed:`, err));

            // Start audio if available
            if (show.audio) {
                const audio = document.getElementById(show.audio);
                if (audio) {
                    console.log(`🎵 Playing audio: ${show.audio}`);
                    audio.currentTime = 0;
                    audio.play()
                        .then(() => console.log(`✅ ${show.name} audio playing`))
                        .catch(err => {
                            console.error(`❌ ${show.name} audio play failed:`, err);
                            alert(`⚠️ ${show.name} audio gagal! Pastikan file audio ada.`);
                        });
                } else {
                    console.error(`❌ Audio element not found: ${show.audio}`);
                }
            } else {
                console.log(`ℹ️ ${show.name} has no audio (choreography only)`);
            }

            // Wait for show duration, then pause
            console.log(`⏱️ Waiting ${show.duration / 1000}s for ${show.name} to finish...`);
            setTimeout(() => {
                if (!this.isRunning) {
                    console.log('⚠️ Sequence stopped by user');
                    return;
                }

                console.log(`⏸ ${show.name} FINISHED, pausing for 3 seconds...`);
                this.updateStatus(`Pausing (3s)`, 'pause');
                this.stopAll();

                // Wait 3 seconds, then next show
                setTimeout(() => {
                    if (!this.isRunning) {
                        console.log('⚠️ Sequence stopped during pause');
                        return;
                    }
                    this.currentShow++;
                    this.playNextShow();
                }, this.pauseDuration);

            }, show.duration);
        }, 200); // 200ms delay for clean state
    }

    updateStatus(message, type) {
        const statusEl = document.getElementById('sequenceStatus');
        if (statusEl) {
            statusEl.textContent = message;
            statusEl.className = `text-center text-sm font-semibold mt-2 ${
                type === 'playing' ? 'text-green-600' :
                type === 'pause' ? 'text-yellow-600' :
                type === 'success' ? 'text-blue-600' :
                type === 'stopped' ? 'text-red-600' :
                'text-gray-600'
            }`;
        }
        console.log(`📊 Status: ${message}`);
    }
}

// Global instance
let autoSequencer = null;

function initAutoSequencer() {
    if (!autoSequencer) {
        autoSequencer = new AutoSequencer();
        console.log('✅ Auto-Sequencer initialized');
        console.log('🔍 Debug mode: ON');
        console.log('📌 Shows configured:', autoSequencer.shows.length);
    }
}

function startAutoSequence() {
    console.log('\n🚀 ========== START AUTO SEQUENCE CLICKED ==========');
    initAutoSequencer();
    autoSequencer.start();
}

function stopAutoSequence() {
    console.log('\n⏹️ ========== STOP AUTO SEQUENCE CLICKED ==========');
    if (autoSequencer) {
        autoSequencer.stop();
    } else {
        console.warn('⚠️ Auto-sequencer not initialized');
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    console.log('📄 Page loaded, initializing Auto-Sequencer...');
    initAutoSequencer();
});

console.log('✅ SIMPLE_AUTO_SEQUENCE.js v1.1 loaded successfully');
console.log('🔧 Bug fix: isRunning now properly resets after sequence complete');
