const fs = require('fs');
const path = require('path');

const file = path.join(__dirname, 'resources', 'views', 'destinasi.blade.php');
let content = fs.readFileSync(file, 'utf8');

// 1. Replace the buttons
const btnRegex = /(<a href="booking\.html\?destinasi=([^"]+)" class="dest-book-btn"><i class="fas fa-calendar-check"><\/i> Booking<\/a>)/g;
content = content.replace(btnRegex, `<div class="dest-action-btns">
                                <button class="dest-map-btn open-map-modal" data-map-link="">
                                    <i class="fas fa-map-marked-alt"></i> Maps
                                </button>
                                $1
                            </div>`);

// 2. Add CSS
const cssToAdd = `
        /* --- BUNGKUSAN TOMBOL KARTU --- */
        .dest-action-btns { display: flex; gap: 0.5rem; align-items: center; }
        .dest-map-btn { display: inline-flex; align-items: center; gap: 0.4rem; background: #f8fafc; color: var(--primary, #ff6b35); border: 1px solid var(--primary, #ff6b35); padding: 0.55rem 1rem; border-radius: 50px; font-size: 0.82rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease; }
        .dest-map-btn:hover { background: var(--primary, #ff6b35); color: #fff; box-shadow: 0 4px 12px rgba(255, 107, 53, 0.25); }
        .maps-modal-overlay { position: fixed; inset: 0; background: rgba(0, 0, 0, 0.75); backdrop-filter: blur(4px); z-index: 99999; display: flex; align-items: center; justify-content: center; opacity: 0; visibility: hidden; transition: all 0.3s ease-in-out; }
        .maps-modal-overlay.active { opacity: 1; visibility: visible; }
        .maps-modal-content { background: #fff; width: 90%; max-width: 700px; border-radius: 12px; padding: 1.5rem; position: relative; transform: scale(0.9); transition: all 0.3s ease-in-out; box-shadow: 0 20px 40px rgba(0,0,0,0.3); }
        .maps-modal-overlay.active .maps-modal-content { transform: scale(1); }
        .maps-modal-title { margin-top: 0; margin-bottom: 1rem; font-size: 1.3rem; font-weight: 700; color: var(--text-dark, #1a1a1a); }
        .maps-modal-close { position: absolute; top: 1rem; right: 1.5rem; background: transparent; border: none; font-size: 2rem; line-height: 1; color: #666; cursor: pointer; transition: color 0.3s; }
        .maps-modal-close:hover { color: #e63946; }
        .maps-iframe-container { width: 100%; height: 400px; background: #f1f5f9; border-radius: 8px; overflow: hidden; }
        @media (max-width: 500px) { .maps-iframe-container { height: 300px; } .dest-action-btns { flex-direction: column; width: 100%; } .dest-map-btn, .dest-book-btn { width: 100%; justify-content: center; } }
`;

if (!content.includes('.dest-action-btns { display: flex')) {
    content = content.replace('</style>', cssToAdd + '\n    </style>');
}

// 3. Add Modal HTML and JS before </body>
const modalAndJs = `
    <!-- Modal Maps -->
    <div id="mapsModal" class="maps-modal-overlay">
        <div class="maps-modal-content">
            <button id="closeMapsModal" class="maps-modal-close">&times;</button>
            <h3 class="maps-modal-title">Lokasi Destinasi</h3>
            <div class="maps-iframe-container">
                <iframe id="mapsIframe" src="" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const mapsModal = document.getElementById('mapsModal');
        const closeMapsModal = document.getElementById('closeMapsModal');
        const mapsIframe = document.getElementById('mapsIframe');
        const openMapButtons = document.querySelectorAll('.open-map-modal');

        openMapButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault(); 
                const mapUrl = button.getAttribute('data-map-link');
                if (mapUrl) { mapsIframe.src = mapUrl; } else { mapsIframe.src = ''; }
                mapsModal.classList.add('active');
            });
        });

        const closeModal = () => {
            mapsModal.classList.remove('active');
            setTimeout(() => { mapsIframe.src = ''; }, 300);
        };

        if(closeMapsModal) closeMapsModal.addEventListener('click', closeModal);

        if(mapsModal) {
            mapsModal.addEventListener('click', (e) => {
                if (e.target === mapsModal) closeModal();
            });
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && mapsModal && mapsModal.classList.contains('active')) closeModal();
        });
    });
    </script>
`;

if (!content.includes('id="mapsModal"')) {
    content = content.replace('</body>', modalAndJs + '\n</body>');
}

fs.writeFileSync(file, content, 'utf8');
console.log('File destinasi.blade.php updated successfully!');
