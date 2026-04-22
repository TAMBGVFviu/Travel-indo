// ═══════════════════════════════════════════════════════════
// DESTINATION DATA — Packing Lists & Food Recommendations
// Setiap destinasi memiliki data unik yang berbeda-beda
// ═══════════════════════════════════════════════════════════

const DEST_DATA = {
    "Bali": {
        img: "dest-bali.png",
        loc: "Bali, Indonesia",
        desc: "Pulau Dewata yang menawarkan perpaduan sempurna antara keindahan alam, warisan budaya Hindu, dan kehidupan malam yang semarak. Dari sawah terasering Tegallalang hingga pura-pura megah, Bali tak pernah gagal memikat hati.",
        packing: {
            "Pakaian": [
                { icon: "fa-tshirt", item: "Pakaian ringan & breathable" },
                { icon: "fa-tshirt", item: "Baju renang / swimsuit" },
                { icon: "fa-hat-cowboy", item: "Topi & kacamata hitam" },
                { icon: "fa-vest-patches", item: "Sarung / selendang (untuk pura)" }
            ],
            "Perlengkapan": [
                { icon: "fa-pump-soap", item: "Sunscreen SPF 50+" },
                { icon: "fa-spray-can", item: "Anti nyamuk / insect repellent" },
                { icon: "fa-umbrella", item: "Payung lipat (musim hujan)" },
                { icon: "fa-shoe-prints", item: "Sandal tahan air" }
            ],
            "Elektronik": [
                { icon: "fa-camera", item: "Kamera / GoPro waterproof" },
                { icon: "fa-plug", item: "Power bank 20.000 mAh" },
                { icon: "fa-sim-card", item: "Kartu SIM lokal (Telkomsel)" }
            ],
            "Dokumen": [
                { icon: "fa-id-card", item: "KTP / Passport" },
                { icon: "fa-file-alt", item: "Print voucher hotel & tiket" },
                { icon: "fa-money-bill", item: "Uang tunai & kartu debit" }
            ]
        },
        food: [
            { emoji: "🐷", name: "Babi Guling Ibu Oka", desc: "Warung legendaris di Ubud. Babi guling khas Bali dgn bumbu rempah lengkap, kulit krispi.", tags: ["Ubud", "Babi Guling", "Rp 50K-100K"] },
            { emoji: "🦆", name: "Bebek Bengil (Dirty Duck)", desc: "Bebek goreng krispi dgn sambal matah & lalapan segar. View ke sawah terasering.", tags: ["Ubud", "Bebek", "Rp 80K-150K"] },
            { emoji: "🐟", name: "Jimbaran Seafood Cafe", desc: "Dinner seafood bakar di tepi pantai Jimbaran, nikmati sunset sambil makan ikan bakar.", tags: ["Jimbaran", "Seafood", "Rp 100K-250K"] },
            { emoji: "🍜", name: "Warung Nasi Ayam Kedewatan", desc: "Nasi campur Bali lengkap dgn ayam betutu, sate lilit, lawar & sambal matah.", tags: ["Ubud", "Nasi Campur", "Rp 35K-60K"] },
            { emoji: "☕", name: "Luwak Coffee Plantation", desc: "Coba kopi luwak asli Bali langsung dari kebun. Bisa tur kebun kopi gratis!", tags: ["Kintamani", "Kopi", "Rp 50K-80K"] }
        ]
    },
    "Yogyakarta": {
        img: "dest-jogja.png",
        loc: "Yogyakarta, Jawa Tengah",
        desc: "Kota gudeg yang kaya budaya Jawa, dengan Keraton Yogyakarta, Candi Borobudur & Prambanan sebagai daya tarik utama. Jogja selalu istimewa!",
        packing: {
            "Pakaian": [
                { icon: "fa-tshirt", item: "Pakaian sopan (untuk candi)" },
                { icon: "fa-tshirt", item: "Kaos oblong nyaman" },
                { icon: "fa-hat-cowboy", item: "Topi untuk panas siang" },
                { icon: "fa-shoe-prints", item: "Sepatu walking / sneakers" }
            ],
            "Perlengkapan": [
                { icon: "fa-pump-soap", item: "Sunscreen & moisturizer" },
                { icon: "fa-bottle-water", item: "Botol minum refill" },
                { icon: "fa-umbrella", item: "Payung / jas hujan" },
                { icon: "fa-backpack", item: "Tas ransel kecil harian" }
            ],
            "Khusus Jogja": [
                { icon: "fa-money-bill", item: "Uang kecil (untuk pasar)" },
                { icon: "fa-map", item: "Peta wisata offline" },
                { icon: "fa-mask", item: "Masker (Borobudur pagi dingin)" }
            ]
        },
        food: [
            { emoji: "🍛", name: "Gudeg Yu Djum", desc: "Gudeg basah/kering asli Jogja. Legendaris sejak 1951. Wajib dicoba nasi gudeg komplit!", tags: ["Wijilan", "Gudeg", "Rp 20K-40K"] },
            { emoji: "🐔", name: "Ayam Goreng Bu Tini", desc: "Ayam kampung goreng krispi dgn sambal terasi & lalapan. Nasi hangat unlimited!", tags: ["Kaliurang", "Ayam Goreng", "Rp 25K-45K"] },
            { emoji: "☕", name: "Kopi Joss (Angkringan)", desc: "Uniknya kopi ini diberi arang panas! Rasakan sensasi kopi Jogja di Angkringan Tugu.", tags: ["Malioboro", "Kopi", "Rp 5K-15K"] },
            { emoji: "🍢", name: "Sate Klathak Pak Pong", desc: "Sate kambing muda tusuk besi, bumbu sederhana garam saja. Legendaris di Bantul!", tags: ["Bantul", "Sate", "Rp 30K-60K"] },
            { emoji: "🍫", name: "Bakpia Pathok 25", desc: "Oleh-oleh wajib! Bakpia isi kacang hijau, coklat, keju. Beli langsung dari pabrik.", tags: ["Pathuk", "Oleh-oleh", "Rp 25K-50K"] }
        ]
    },
    "Bromo": {
        img: "foto1.jpg",
        loc: "Probolinggo, Jawa Timur",
        desc: "Gunung berapi aktif dgn lautan pasir & sunrise yang dramatis. Bromo menjadi ikon wisata alam Jawa Timur yang wajib dikunjungi.",
        packing: {
            "Pakaian Hangat (WAJIB!)": [
                { icon: "fa-mitten", item: "Jaket tebal / down jacket" },
                { icon: "fa-mitten", item: "Sarung tangan & syal" },
                { icon: "fa-socks", item: "Kaos kaki tebal 2-3 pasang" },
                { icon: "fa-hat-cowboy", item: "Topi kupluk / beanie" }
            ],
            "Perlengkapan Trekking": [
                { icon: "fa-shoe-prints", item: "Sepatu hiking / boots" },
                { icon: "fa-flashlight", item: "Senter / headlamp" },
                { icon: "fa-mask", item: "Masker (pasir vulkanik)" },
                { icon: "fa-tint", item: "Botol air minum 1.5L" }
            ],
            "Penting": [
                { icon: "fa-camera", item: "Kamera + tripod mini" },
                { icon: "fa-plug", item: "Power bank (charging jarang)" },
                { icon: "fa-pills", item: "Obat mabuk perjalanan" },
                { icon: "fa-cookie", item: "Snack & makanan ringan" }
            ]
        },
        food: [
            { emoji: "🥛", name: "Susu Segar Bromo", desc: "Susu sapi murni hangat langsung dari peternak lokal di kawasan Bromo. Perfect di pagi dingin!", tags: ["Cemoro Lawang", "Minuman", "Rp 10K-15K"] },
            { emoji: "🍜", name: "Mie Rebus & Indomie Warung Bromo", desc: "Mie kuah panas di ketinggian 2.000m saat subuh. Nikmat luar biasa setelah lihat sunrise!", tags: ["Penanjakan", "Mie", "Rp 15K-25K"] },
            { emoji: "🌽", name: "Jagung Bakar & Singkong", desc: "Jagung bakar dan singkong goreng hangat di area lautan pasir. Street food khas Bromo.", tags: ["Lautan Pasir", "Snack", "Rp 10K-20K"] },
            { emoji: "🍗", name: "RM Adi Jaya Probolinggo", desc: "Nasi rawon hitam khas Jawa Timur. Kuah hitam kental dgn daging empuk!", tags: ["Probolinggo", "Rawon", "Rp 25K-45K"] }
        ]
    },
    "Raja Ampat": {
        img: "foto5.jpg",
        loc: "Papua Barat",
        desc: "Surga bawah laut terkaya di dunia dgn 1.500+ spesies ikan & 75% spesies terumbu karang dunia. Pemandangan karstnya mengagumkan!",
        packing: {
            "Peralatan Snorkeling/Diving": [
                { icon: "fa-water", item: "Masker snorkel pribadi" },
                { icon: "fa-water", item: "Wet suit / rash guard" },
                { icon: "fa-shoe-prints", item: "Fins / sepatu karang" },
                { icon: "fa-camera", item: "Underwater camera / GoPro" }
            ],
            "Pakaian": [
                { icon: "fa-tshirt", item: "Baju renang 3-4 set" },
                { icon: "fa-tshirt", item: "Pakaian quick-dry" },
                { icon: "fa-hat-cowboy", item: "Topi boonie waterproof" }
            ],
            "Survival Kit": [
                { icon: "fa-pump-soap", item: "Sunscreen reef-safe SPF 50+" },
                { icon: "fa-first-aid", item: "Obat anti mabuk laut" },
                { icon: "fa-spray-can", item: "Anti nyamuk kuat (malaria area)" },
                { icon: "fa-pills", item: "P3K pribadi lengkap" },
                { icon: "fa-plug", item: "Solar charger (listrik terbatas)" },
                { icon: "fa-tint-slash", item: "Dry bag waterproof" }
            ]
        },
        food: [
            { emoji: "🐟", name: "Ikan Bakar Kuning Papua", desc: "Ikan kakap/kerapu bakar dgn bumbu kunyit khas Papua. Segar langsung dari laut!", tags: ["Waisai", "Ikan Bakar", "Rp 50K-80K"] },
            { emoji: "🦞", name: "Lobster Bakar Homestay", desc: "Lobster segar bakar di homestay lokal. Harga sangat terjangkau dibanding kota!", tags: ["Arborek", "Lobster", "Rp 80K-150K"] },
            { emoji: "🍌", name: "Papeda & Ikan Kuah Kuning", desc: "Makanan tradisional Papua dari sagu. Tekstur unik, wajib dicoba!", tags: ["Sorong", "Tradisional", "Rp 25K-40K"] },
            { emoji: "🥥", name: "Kelapa Muda Raja Ampat", desc: "Kelapa muda segar langsung petik. Menyegarkan setelah snorkeling!", tags: ["Pianemo", "Minuman", "Rp 10K-20K"] }
        ]
    },
    "Komodo": {
        img: "foto3.jpg",
        loc: "Labuan Bajo, NTT",
        desc: "Taman Nasional Komodo — rumah bagi hewan purba komodo dan keindahan alam pantai pink, bukit savana, dan laut biru turquoise.",
        packing: {
            "Pakaian": [
                { icon: "fa-tshirt", item: "Pakaian trekking ringan" },
                { icon: "fa-tshirt", item: "Baju renang & rashguard" },
                { icon: "fa-shoe-prints", item: "Sepatu trekking (bukan sandal!)" },
                { icon: "fa-hat-cowboy", item: "Topi & buff multifungsi" }
            ],
            "Keamanan": [
                { icon: "fa-first-aid", item: "P3K (antiseptik, plester)" },
                { icon: "fa-spray-can", item: "Insect repellent kuat" },
                { icon: "fa-pump-soap", item: "Sunscreen SPF 50+" },
                { icon: "fa-binoculars", item: "Teropong (spotting komodo)" }
            ],
            "Perlengkapan Laut": [
                { icon: "fa-water", item: "Snorkeling set" },
                { icon: "fa-camera", item: "Waterproof camera" },
                { icon: "fa-tint-slash", item: "Dry bag 15-20L" },
                { icon: "fa-bottle-water", item: "Botol air min 2L/hari" }
            ]
        },
        food: [
            { emoji: "🐙", name: "Ikan Kakap Asam Manis", desc: "Ikan kakap segar olahan khas NTT. Rasa asam segar sangat khas Flores!", tags: ["Labuan Bajo", "Seafood", "Rp 45K-80K"] },
            { emoji: "🍚", name: "Se'i Sapi Flores", desc: "Daging sapi asap tradisional NTT. Aroma smoky dgn tekstur empuk, disajikan dgn sambal lu'at.", tags: ["Ruteng", "Daging Asap", "Rp 35K-60K"] },
            { emoji: "🦐", name: "Seafood BBQ di Pelabuhan", desc: "Seafood segar bakar di warung pelabuhan Labuan Bajo. Harga nelayan, rasa restoran!", tags: ["Pelabuhan", "BBQ", "Rp 60K-120K"] },
            { emoji: "🫖", name: "Kopi Flores Manggarai", desc: "Kopi arabika single origin dari dataran tinggi Flores. Aroma bunga & coklat.", tags: ["Wae Rebo", "Kopi", "Rp 15K-30K"] }
        ]
    },
    "Danau Toba": {
        img: "dest-toba.png",
        loc: "Sumatera Utara",
        desc: "Danau vulkanik terbesar di dunia dgn Pulau Samosir di tengahnya. Budaya Batak, rumah adat bolon, dan ketenangan alam yang tiada tara.",
        packing: {
            "Pakaian": [
                { icon: "fa-tshirt", item: "Jaket tipis (udara sejuk)" },
                { icon: "fa-tshirt", item: "Pakaian kasual nyaman" },
                { icon: "fa-shoe-prints", item: "Sepatu trekking ringan" },
                { icon: "fa-tshirt", item: "Baju renang (pemandian air panas)" }
            ],
            "Perlengkapan": [
                { icon: "fa-camera", item: "Kamera wide-angle (danau luas)" },
                { icon: "fa-umbrella", item: "Jas hujan / poncho" },
                { icon: "fa-plug", item: "Power bank besar" },
                { icon: "fa-bottle-water", item: "Botol minum refill" }
            ],
            "Khusus Toba": [
                { icon: "fa-music", item: "Headphone (live music Batak)" },
                { icon: "fa-money-bill", item: "Uang tunai (ATM jarang)" },
                { icon: "fa-book", item: "Buku/journal perjalanan" }
            ]
        },
        food: [
            { emoji: "🐷", name: "Babi Panggang Karo (BPK)", desc: "Babi panggang khas Batak dgn bumbu andaliman & daun jeruk. Pedas nampol!", tags: ["Parapat", "BPK", "Rp 35K-60K"] },
            { emoji: "🐟", name: "Ikan Mas Arsik", desc: "Ikan mas bumbu kuning khas Batak Toba. Dimasak dgn andaliman & kecombrang.", tags: ["Samosir", "Tradisional", "Rp 30K-50K"] },
            { emoji: "🍜", name: "Mie Gomak (Spaghetti Batak)", desc: "Mie tebal khas Batak dgn kuah santan gurih. Disebut spaghetti-nya orang Batak!", tags: ["Samosir", "Mie", "Rp 20K-35K"] },
            { emoji: "☕", name: "Kopi Sidikalang", desc: "Kopi arabika premium dari dataran tinggi Sidikalang. Aroma khas pegunungan!", tags: ["Sidikalang", "Kopi", "Rp 10K-25K"] }
        ]
    },
    "Labuan Bajo": {
        img: "dest-labuanbajo.png",
        loc: "Flores, NTT",
        desc: "Gerbang menuju Taman Nasional Komodo dgn sunset spektakuler, sailing trip, dan perairan kristal biru turquoise.",
        packing: {
            "Pakaian": [
                { icon: "fa-tshirt", item: "Pakaian ringan & quick-dry" },
                { icon: "fa-tshirt", item: "Baju renang 2-3 set" },
                { icon: "fa-shoe-prints", item: "Sandal trekking & sneakers" },
                { icon: "fa-hat-cowboy", item: "Topi & sunglasses" }
            ],
            "Sailing Trip": [
                { icon: "fa-tint-slash", item: "Dry bag waterproof" },
                { icon: "fa-water", item: "Snorkeling gear pribadi" },
                { icon: "fa-pills", item: "Obat anti mabuk laut" },
                { icon: "fa-camera", item: "GoPro + floating grip" }
            ],
            "Essentials": [
                { icon: "fa-pump-soap", item: "Sunscreen reef-safe" },
                { icon: "fa-plug", item: "Power bank (kapal tak ada colokan)" },
                { icon: "fa-cookie", item: "Snack pribadi (sailing)" },
                { icon: "fa-first-aid", item: "Obat pribadi & P3K" }
            ]
        },
        food: [
            { emoji: "🐟", name: "Ikan Kuah Asam Flores", desc: "Sup ikan segar khas Flores dgn kuah asam pedas. Cocok makan siang setelah sailing!", tags: ["LB Town", "Sup Ikan", "Rp 35K-60K"] },
            { emoji: "🦞", name: "Le Pirate Rooftop", desc: "Restoran rooftop dgn view sunset terbaik di LB. Lobster, pizza & cocktail.", tags: ["Labuan Bajo", "Fine Dining", "Rp 100K-300K"] },
            { emoji: "🍛", name: "Nasi Campur Mama LB", desc: "Nasi campur khas Flores dgn daging se'i, sambal, & sayur pakis. Murah meriah!", tags: ["Pasar", "Nasi Campur", "Rp 20K-35K"] },
            { emoji: "🫖", name: "Kopi Flores di Cafe Under Star", desc: "Ngopi bawah bintang dgn kopi Flores Bajawa. Suasana cozy di tepi laut.", tags: ["Waterfront", "Kopi", "Rp 20K-40K"] }
        ]
    },
    "Nusa Penida": {
        img: "dest-nusapenida.png",
        loc: "Bali, Indonesia",
        desc: "Pulau eksotis dgn Kelingking Beach, Broken Beach, Angel's Billabong & Crystal Bay. Spot foto ikonik dan snorkeling dgn manta ray!",
        packing: {
            "Pakaian": [
                { icon: "fa-tshirt", item: "Baju renang & rashguard" },
                { icon: "fa-tshirt", item: "Pakaian ringan 2-3 set" },
                { icon: "fa-shoe-prints", item: "Sandal gunung (jalur terjal!)" },
                { icon: "fa-hat-cowboy", item: "Topi & sunglasses" }
            ],
            "Wajib Bawa": [
                { icon: "fa-pump-soap", item: "Sunscreen SPF 50+ (panas!)" },
                { icon: "fa-bottle-water", item: "Air minum 2L (sulit beli)" },
                { icon: "fa-camera", item: "Kamera waterproof" },
                { icon: "fa-plug", item: "Power bank besar" }
            ],
            "Keamanan": [
                { icon: "fa-first-aid", item: "Plester, antiseptik (jalur curam)" },
                { icon: "fa-spray-can", item: "Insect repellent" },
                { icon: "fa-pills", item: "Obat mabuk laut (fast boat)" },
                { icon: "fa-id-card", item: "KTP & asuransi travel" }
            ]
        },
        food: [
            { emoji: "🥥", name: "Penida Colada Cafe", desc: "Smoothie bowl & kelapa muda di tepi tebing. View Kelingking Beach dari atas!", tags: ["Kelingking", "Kafe", "Rp 30K-60K"] },
            { emoji: "🍜", name: "Warung Amok Nusa Penida", desc: "Nasi goreng & mie goreng autentik ala Bali. Murah, banyak, enak!", tags: ["Toyapakeh", "Lokal", "Rp 20K-35K"] },
            { emoji: "🐟", name: "Full Moon Seafood", desc: "Seafood bakar segar di Crystal Bay. Ikan, cumi, udang langsung dari nelayan!", tags: ["Crystal Bay", "Seafood", "Rp 50K-100K"] },
            { emoji: "🍦", name: "La Bella Gelato", desc: "Gelato Italia artisan dgn view laut. Rasa kelapa & mangga jadi favorit!", tags: ["Sampalan", "Dessert", "Rp 25K-40K"] }
        ]
    },
    "Lombok": {
        img: "foto7.jpg",
        loc: "Nusa Tenggara Barat",
        desc: "Pendakian Rinjani 3.726 mdpl dgn Danau Segara Anak. Pantai Tanjung Aan, Senggigi, Gili Islands, air terjun Sendang Gile!",
        packing: {
            "Pendakian Rinjani": [
                { icon: "fa-mitten", item: "Jaket tebal (suhu 0-5°C di puncak)" },
                { icon: "fa-shoe-prints", item: "Sepatu hiking waterproof" },
                { icon: "fa-campground", item: "Sleeping bag (bisa sewa)" },
                { icon: "fa-tint", item: "Botol air 2L + water purifier" },
                { icon: "fa-cookie", item: "Trail mix & energy bar" },
                { icon: "fa-flashlight", item: "Headlamp + baterai cadangan" }
            ],
            "Pantai & Gili": [
                { icon: "fa-tshirt", item: "Baju renang 2-3 set" },
                { icon: "fa-water", item: "Snorkeling mask" },
                { icon: "fa-pump-soap", item: "Sunscreen waterproof" },
                { icon: "fa-bicycle", item: "Helm sepeda (Gili sewa sepeda)" }
            ]
        },
        food: [
            { emoji: "🌶️", name: "Ayam Taliwang Pelita", desc: "Ayam bakar bumbu pedas khas Lombok. Pedasnya nendang! Disajikan dgn plecing kangkung.", tags: ["Mataram", "Ayam Taliwang", "Rp 25K-45K"] },
            { emoji: "🍜", name: "Mie Ayam Bebalung", desc: "Sup iga sapi khas Lombok dgn kuah bening gurih. Daging jatuh dari tulangnya!", tags: ["Senggigi", "Bebalung", "Rp 30K-50K"] },
            { emoji: "🥗", name: "Plecing Kangkung", desc: "Kangkung rebus dgn sambal tomat + terasi yang super pedas. Makanan wajib Lombok!", tags: ["Lokal", "Sambal", "Rp 10K-20K"] },
            { emoji: "🥞", name: "Roti Pancong Gili T", desc: "Jajanan kue pancong kelapa hangat di pinggir pantai Gili Trawangan.", tags: ["Gili T", "Snack", "Rp 10K-15K"] }
        ]
    },
    "Wakatobi": {
        img: "foto6.jpg",
        loc: "Sulawesi Tenggara",
        desc: "Taman Nasional Laut dgn 750+ spesies karang & 942 spesies ikan. Wangi-Wangi, Kaledupa, Tomia, Binongko — empat pulau surga penyelam.",
        packing: {
            "Diving & Snorkeling": [
                { icon: "fa-water", item: "Full snorkeling/diving set" },
                { icon: "fa-tshirt", item: "Wetsuit (arus bisa dingin)" },
                { icon: "fa-camera", item: "Underwater camera + housing" },
                { icon: "fa-id-card", item: "Sertifikat diving (PADI/SSI)" }
            ],
            "Survival": [
                { icon: "fa-pills", item: "Obat malaria (konsultasi dokter)" },
                { icon: "fa-spray-can", item: "Anti nyamuk DEET 50%" },
                { icon: "fa-pump-soap", item: "Sunscreen reef-safe" },
                { icon: "fa-plug", item: "Solar charger (listrik terbatas)" },
                { icon: "fa-money-bill", item: "Uang tunai banyak (tak ada ATM)" }
            ]
        },
        food: [
            { emoji: "🐟", name: "Ikan Parende", desc: "Ikan kerapu kuah asam kuning khas Wakatobi. Kuah bening segar dgn tomat & kemangi.", tags: ["Wangi-Wangi", "Ikan", "Rp 30K-50K"] },
            { emoji: "🦀", name: "Kepiting Kenari", desc: "Kepiting besar dgn bumbu lokal. Daging tebal manis. Hanya ada di Wakatobi!", tags: ["Tomia", "Kepiting", "Rp 60K-100K"] },
            { emoji: "🍌", name: "Kasoami (Sagu Bakar)", desc: "Makanan pokok lokal dari sagu bakar. Dimakan dgn ikan kuah atau sambal.", tags: ["Lokal", "Tradisional", "Rp 5K-15K"] }
        ]
    },
    "Derawan": {
        img: "foto4.jpg",
        loc: "Berau, Kalimantan Timur",
        desc: "Danau ubur-ubur tanpa sengat, penyu hijau bertelur, terumbu karang perawan, dan ketenangan pulau tropis yang belum banyak dijamah turis.",
        packing: {
            "Laut & Snorkeling": [
                { icon: "fa-water", item: "Full snorkel set" },
                { icon: "fa-camera", item: "Kamera underwater" },
                { icon: "fa-tshirt", item: "Rashguard & baju renang" },
                { icon: "fa-tint-slash", item: "Dry bag 20L" }
            ],
            "Perlengkapan Pulau": [
                { icon: "fa-pump-soap", item: "Sunscreen & after-sun lotion" },
                { icon: "fa-spray-can", item: "Anti nyamuk industrial" },
                { icon: "fa-plug", item: "Power bank 20.000 mAh" },
                { icon: "fa-money-bill", item: "Cash banyak (minim ATM)" },
                { icon: "fa-pills", item: "Obat diare & mual" },
                { icon: "fa-flashlight", item: "Senter (lihat penyu malam)" }
            ]
        },
        food: [
            { emoji: "🐢", name: "Ikan Bakar Derawan", desc: "Ikan segar tangkapan nelayan dibakar dgn bumbu kecap & sambal. View laut jernih!", tags: ["Pulau Derawan", "Ikan Bakar", "Rp 35K-60K"] },
            { emoji: "🦐", name: "Udang Galah Berau", desc: "Udang galah air tawar berukuran jumbo khas sungai Berau. Digoreng tepung renyah!", tags: ["Berau", "Udang", "Rp 50K-80K"] },
            { emoji: "🍛", name: "Nasi Kuning Banjar", desc: "Nasi kuning khas Banjar dgn lauk ayam, telur, & sambal. Sarapan andalan!", tags: ["Tanjung Redeb", "Nasi Kuning", "Rp 15K-25K"] }
        ]
    },
    "Toraja": {
        img: "foto8.jpg",
        loc: "Tana Toraja, Sulawesi Selatan",
        desc: "Negeri di atas awan dgn tongkonan, upacara Rambu Solo, kuburan batu, tau-tau, & pemandangan sawah bertingkat yang memukau.",
        packing: {
            "Pakaian": [
                { icon: "fa-tshirt", item: "Jaket tipis (dataran tinggi sejuk)" },
                { icon: "fa-tshirt", item: "Pakaian sopan gelap (upacara)" },
                { icon: "fa-shoe-prints", item: "Sepatu trekking waterproof" },
                { icon: "fa-umbrella", item: "Jas hujan / poncho" }
            ],
            "Perlengkapan Budaya": [
                { icon: "fa-camera", item: "Kamera + lensa zoom jauh" },
                { icon: "fa-gift", item: "Oleh-oleh (jika hadiri upacara)" },
                { icon: "fa-book", item: "Buku sejarah Toraja (recommended)" },
                { icon: "fa-money-bill", item: "Uang tunai banyak" }
            ],
            "Essentials": [
                { icon: "fa-plug", item: "Power bank & charger" },
                { icon: "fa-first-aid", item: "P3K ringan" },
                { icon: "fa-spray-can", item: "Anti nyamuk" },
                { icon: "fa-map", item: "GPS offline (sinyal lemah)" }
            ]
        },
        food: [
            { emoji: "🐷", name: "Pa'piong (Babi/Ayam Bambu)", desc: "Daging dimasak dalam bambu dgn bumbu rempah tradisional. Asap bambu bikin unik!", tags: ["Rantepao", "Tradisional", "Rp 30K-50K"] },
            { emoji: "🐃", name: "Daging Kerbau Panggang", desc: "Daging kerbau panggang bumbu khas saat upacara adat. Langka & sangat istimewa.", tags: ["Makale", "Daging Kerbau", "Rp 40K-70K"] },
            { emoji: "☕", name: "Kopi Toraja Kalosi", desc: "Kopi arabika premium single origin dari dataran tinggi Toraja. World famous!", tags: ["Kalosi", "Kopi", "Rp 10K-25K"] },
            { emoji: "🍛", name: "Nasi Bambu Toraja", desc: "Nasi dimasak dalam ruas bambu muda. Aroma bambu meresap sempurna ke nasi!", tags: ["Lemo", "Nasi", "Rp 15K-30K"] }
        ]
    }
};
