import { LANDSCAPE_ASSETS, CULTURE_ASSETS, LANDSCAPE_CREDITS, CULTURE_CREDITS, BRAND_ASSETS } from '../assets/media-assets.js';

const brandLogoImg = document.getElementById('brandLogoImg');
if (brandLogoImg) brandLogoImg.src = BRAND_ASSETS.logoWhite;

const CULTURAL_GALLERY = [
    {
        title: 'Istana Basa Pagaruyung',
        caption: 'Arsitektur vernakular dengan atap gonjong menjulang, melambangkan filosofi alam takambang jadi guru.',
        imageUrl: LANDSCAPE_ASSETS.rumahGadangDua,
        credit: LANDSCAPE_CREDITS.rumahGadangDua,
    },
    {
        title: 'Wastra Batik',
        caption: 'Setiap guratan motif menyimpan doa, falsafah hidup, dan catatan perjalanan peradaban maritim.',
        imageUrl: CULTURE_ASSETS.wastraBatik,
        credit: CULTURE_CREDITS.wastraBatik,
    },
    {
        title: 'Tongkonan Tanah Toraja',
        caption: 'Rumah leluhur berbentuk perahu yang menghadap ke utara sebagai pusat ikatan kekerabatan rumpun.',
        imageUrl: LANDSCAPE_ASSETS.tongkonanToraja,
        credit: LANDSCAPE_CREDITS.tongkonanToraja,
    },
    {
        title: 'Tarian Hudoq Dayak Kalimantan Timur',
        caption: 'Tari Hudoq adalah tarian topeng ritual tradisional yang digelar untuk memohon kesuburan, perlindungan dari hama, serta rasa syukur atas hasil pertanian.',
        imageUrl: CULTURE_ASSETS.hudoqDayak,
        credit: CULTURE_CREDITS.hudoqDayak,
    },
    {
        title: 'Masjid Omar Ali Saifuddien',
        caption: 'Mercu Tanda Brunei dengan arsitektur yang memadukan desain Melayu dengan pengaruh Mughal, serta replika perahu kerajaan.',
        imageUrl: LANDSCAPE_ASSETS.masjidOmarBrunei,
        credit: LANDSCAPE_CREDITS.masjidOmarBrunei,
    },
    {
        title: 'Masjid Raya Baiturrahman',
        caption: 'Saksi sejarah kegigihan Kesultanan Aceh Darussalam sebagai poros keilmuan Islam di ujung barat Nusantara.',
        imageUrl: LANDSCAPE_ASSETS.masjidBaiturrahman,
        credit: LANDSCAPE_CREDITS.masjidBaiturrahman,
    },
    {
        title: 'Pura Ulun Danu Beratan',
        caption: 'Harmoni arsitektur suci dan tata kelola air Subak yang mencerminkan keseimbangan manusia dan alam.',
        imageUrl: LANDSCAPE_ASSETS.puraUlunDanu,
        credit: LANDSCAPE_CREDITS.puraUlunDanu,
    },
    {
        title: 'Wau Melayu Kelantan',
        caption: 'Layang-layang tradisional yang dihiasi dengan motif flora yang kompleks dan berwarna-warni, mencerminkan kehalusan seni dan budaya Melayu Kelantan.',
        imageUrl: CULTURE_ASSETS.wauKelantan,
        credit: CULTURE_CREDITS.wauKelantan,
    },
    {
        title: 'Wayang Golek Tatar Sunda',
        caption: 'Seni pertunjukan teater boneka kayu tradisional yang dikendalikan oleh dalang dengan iringan gamelan dan sinden.',
        imageUrl: CULTURE_ASSETS.wayangGolek,
        credit: CULTURE_CREDITS.wayangGolek,
    },
    {
        title: 'Pulau Padar',
        caption: 'Ikon utama dan jantung destinasi di Nusa Tenggara Timur sebagai sebuah situs Warisan Dunia UNESCO',
        imageUrl: LANDSCAPE_ASSETS.padarNtt,
        credit: LANDSCAPE_CREDITS.padarNtt,
    },
];

const NUSANTARA_COUNTRIES = [
      {
        code: 'id',
        flagUrl: 'https://flagcdn.com/w40/id.png',
        name: { id: 'Indonesia', ms: 'Indonesia', en: 'Indonesia' },
        subtitle: { id: '38 Provinsi', ms: '38 Wilayah', en: '38 Provinces' },
        isOther: false,
      },
      {
        code: 'my',
        flagUrl: 'https://flagcdn.com/w40/my.png',
        name: { id: 'Malaysia', ms: 'Malaysia', en: 'Malaysia' },
        subtitle: { id: '13 Negeri & 3 Wilayah Persekutuan', ms: '13 Negeri & 3 Wilayah Persekutuan', en: '13 States & 3 Federal Territories' },
        isOther: false,
      },
      {
        code: 'bn',
        flagUrl: 'https://flagcdn.com/w40/bn.png',
        name: { id: 'Brunei Darussalam', ms: 'Brunei Darussalam', en: 'Brunei Darussalam' },
        subtitle: { id: '4 Daerah', ms: '4 Daerah', en: '4 Districts' },
        isOther: false,
      },
      {
        code: 'sg',
        flagUrl: 'https://flagcdn.com/w40/sg.png',
        name: { id: 'Singapura', ms: 'Singapura', en: 'Singapore' },
        subtitle: { id: '5 Kawasan / Wilayah', ms: '5 Kawasan', en: '5 Regions' },
        isOther: false,
      },
      {
        code: 'th_south',
        flagUrl: 'https://flagcdn.com/w40/th.png',
        name: { id: 'Thailand Selatan', ms: 'Selatan Thailand', en: 'Southern Thailand' },
        subtitle: { id: 'Patani, Narathiwat, Yala, Setul & wilayah Melayu', ms: 'Patani, Narathiwat, Yala, Setul & wilayah Melayu', en: 'Patani, Narathiwat, Yala, Satun & Malay provinces' },
        isOther: false,
      },
      {
        code: 'tl',
        flagUrl: 'https://flagcdn.com/w40/tl.png',
        name: { id: 'Timor Leste', ms: 'Timor-Leste', en: 'Timor-Leste' },
        subtitle: { id: '14 Munisipiu', ms: '14 Perbandaran', en: '14 Municipalities' },
        isOther: false,
      },
      {
        code: 'other',
        flagUrl: null,
        name: { id: 'Lainnya (Luar Nusantara)', ms: 'Lain-lain (Luar Nusantara)', en: 'Other (Outside Nusantara)' },
        subtitle: { id: 'Amerika, Eropa, Asia lainnya, Australia, dll.', ms: 'Amerika, Eropah, Asia lain, Australia, dll.', en: 'Americas, Europe, Rest of Asia, Australia, etc.' },
        isOther: true,
      },
    ];

    // Daftar negara luar Nusantara (Fixed Standardized Names + CDN Flags)
    // Termasuk Thailand secara utuh & Filipina sesuai arahan
    export const GLOBAL_COUNTRIES = [
  { code: 'af', name: 'Afghanistan' },
  { code: 'al', name: 'Albania' },
  { code: 'dz', name: 'Algeria' },
  { code: 'ad', name: 'Andorra' },
  { code: 'ao', name: 'Angola' },
  { code: 'ag', name: 'Antigua and Barbuda' },
  { code: 'ar', name: 'Argentina' },
  { code: 'am', name: 'Armenia' },
  { code: 'au', name: 'Australia' },
  { code: 'at', name: 'Austria' },
  { code: 'az', name: 'Azerbaijan' },
  { code: 'bs', name: 'Bahamas' },
  { code: 'bh', name: 'Bahrain' },
  { code: 'bd', name: 'Bangladesh' },
  { code: 'bb', name: 'Barbados' },
  { code: 'by', name: 'Belarus' },
  { code: 'be', name: 'Belgium' },
  { code: 'bz', name: 'Belize' },
  { code: 'bj', name: 'Benin' },
  { code: 'bt', name: 'Bhutan' },
  { code: 'bo', name: 'Bolivia' },
  { code: 'ba', name: 'Bosnia and Herzegovina' },
  { code: 'bw', name: 'Botswana' },
  { code: 'br', name: 'Brazil' },
  { code: 'bg', name: 'Bulgaria' },
  { code: 'bf', name: 'Burkina Faso' },
  { code: 'bi', name: 'Burundi' },
  { code: 'cv', name: 'Cabo Verde' },
  { code: 'kh', name: 'Cambodia' },
  { code: 'cm', name: 'Cameroon' },
  { code: 'ca', name: 'Canada' },
  { code: 'cf', name: 'Central African Republic' },
  { code: 'td', name: 'Chad' },
  { code: 'cl', name: 'Chile' },
  { code: 'cn', name: 'China' },
  { code: 'co', name: 'Colombia' },
  { code: 'km', name: 'Comoros' },
  { code: 'cg', name: 'Congo' },
  { code: 'cr', name: 'Costa Rica' },
  { code: 'ci', name: "Côte d'Ivoire" },
  { code: 'hr', name: 'Croatia' },
  { code: 'cu', name: 'Cuba' },
  { code: 'cy', name: 'Cyprus' },
  { code: 'cz', name: 'Czechia' },
  { code: 'kp', name: 'Democratic People\'s Republic of Korea' },
  { code: 'cd', name: 'Democratic Republic of the Congo' },
  { code: 'dk', name: 'Denmark' },
  { code: 'dj', name: 'Djibouti' },
  { code: 'dm', name: 'Dominica' },
  { code: 'do', name: 'Dominican Republic' },
  { code: 'ec', name: 'Ecuador' },
  { code: 'eg', name: 'Egypt' },
  { code: 'sv', name: 'El Salvador' },
  { code: 'gq', name: 'Equatorial Guinea' },
  { code: 'er', name: 'Eritrea' },
  { code: 'ee', name: 'Estonia' },
  { code: 'sz', name: 'Eswatini' },
  { code: 'et', name: 'Ethiopia' },
  { code: 'fj', name: 'Fiji' },
  { code: 'fi', name: 'Finland' },
  { code: 'fr', name: 'France' },
  { code: 'ga', name: 'Gabon' },
  { code: 'gm', name: 'Gambia' },
  { code: 'ge', name: 'Georgia' },
  { code: 'de', name: 'Germany' },
  { code: 'gh', name: 'Ghana' },
  { code: 'gr', name: 'Greece' },
  { code: 'gd', name: 'Grenada' },
  { code: 'gt', name: 'Guatemala' },
  { code: 'gn', name: 'Guinea' },
  { code: 'gw', name: 'Guinea-Bissau' },
  { code: 'gy', name: 'Guyana' },
  { code: 'ht', name: 'Haiti' },
  { code: 'hk', name: 'Hong Kong' },
  { code: 'hn', name: 'Honduras' },
  { code: 'hu', name: 'Hungary' },
  { code: 'is', name: 'Iceland' },
  { code: 'in', name: 'India' },
  { code: 'ir', name: 'Iran' },
  { code: 'iq', name: 'Iraq' },
  { code: 'ie', name: 'Ireland' },
  { code: 'it', name: 'Italy' },
  { code: 'jm', name: 'Jamaica' },
  { code: 'jp', name: 'Japan' },
  { code: 'jo', name: 'Jordan' },
  { code: 'kz', name: 'Kazakhstan' },
  { code: 'ke', name: 'Kenya' },
  { code: 'ki', name: 'Kiribati' },
  { code: 'kw', name: 'Kuwait' },
  { code: 'kg', name: 'Kyrgyzstan' },
  { code: 'la', name: 'Laos' },
  { code: 'lv', name: 'Latvia' },
  { code: 'lb', name: 'Lebanon' },
  { code: 'ls', name: 'Lesotho' },
  { code: 'lr', name: 'Liberia' },
  { code: 'ly', name: 'Libya' },
  { code: 'li', name: 'Liechtenstein' },
  { code: 'lt', name: 'Lithuania' },
  { code: 'lu', name: 'Luxembourg' },
  { code: 'mg', name: 'Madagascar' },
  { code: 'mw', name: 'Malawi' },
  { code: 'mv', name: 'Maldives' },
  { code: 'ml', name: 'Mali' },
  { code: 'mt', name: 'Malta' },
  { code: 'mh', name: 'Marshall Islands' },
  { code: 'mr', name: 'Mauritania' },
  { code: 'mu', name: 'Mauritius' },
  { code: 'mx', name: 'Mexico' },
  { code: 'fm', name: 'Micronesia' },
  { code: 'md', name: 'Moldova' },
  { code: 'mc', name: 'Monaco' },
  { code: 'mn', name: 'Mongolia' },
  { code: 'me', name: 'Montenegro' },
  { code: 'ma', name: 'Morocco' },
  { code: 'mz', name: 'Mozambique' },
  { code: 'mm', name: 'Myanmar' },
  { code: 'na', name: 'Namibia' },
  { code: 'nr', name: 'Nauru' },
  { code: 'np', name: 'Nepal' },
  { code: 'nl', name: 'Netherlands' },
  { code: 'nz', name: 'New Zealand' },
  { code: 'ni', name: 'Nicaragua' },
  { code: 'ne', name: 'Niger' },
  { code: 'ng', name: 'Nigeria' },
  { code: 'mk', name: 'North Macedonia' },
  { code: 'no', name: 'Norway' },
  { code: 'om', name: 'Oman' },
  { code: 'pk', name: 'Pakistan' },
  { code: 'pw', name: 'Palau' },
  { code: 'ps', name: 'Palestine' },
  { code: 'pa', name: 'Panama' },
  { code: 'pg', name: 'Papua New Guinea' },
  { code: 'py', name: 'Paraguay' },
  { code: 'pe', name: 'Peru' },
  { code: 'ph', name: 'Philippines' },
  { code: 'pl', name: 'Poland' },
  { code: 'pt', name: 'Portugal' },
  { code: 'qa', name: 'Qatar' },
  { code: 'kr', name: 'South Korea' },
  { code: 'ro', name: 'Romania' },
  { code: 'ru', name: 'Russia' },
  { code: 'rw', name: 'Rwanda' },
  { code: 'kn', name: 'Saint Kitts and Nevis' },
  { code: 'lc', name: 'Saint Lucia' },
  { code: 'vc', name: 'Saint Vincent and the Grenadines' },
  { code: 'ws', name: 'Samoa' },
  { code: 'sm', name: 'San Marino' },
  { code: 'st', name: 'Sao Tome and Principe' },
  { code: 'sa', name: 'Saudi Arabia' },
  { code: 'sn', name: 'Senegal' },
  { code: 'rs', name: 'Serbia' },
  { code: 'sc', name: 'Seychelles' },
  { code: 'sl', name: 'Sierra Leone' },
  { code: 'sk', name: 'Slovakia' },
  { code: 'si', name: 'Slovenia' },
  { code: 'sb', name: 'Solomon Islands' },
  { code: 'so', name: 'Somalia' },
  { code: 'za', name: 'South Africa' },
  { code: 'ss', name: 'South Sudan' },
  { code: 'es', name: 'Spain' },
  { code: 'lk', name: 'Sri Lanka' },
  { code: 'sd', name: 'Sudan' },
  { code: 'sr', name: 'Suriname' },
  { code: 'se', name: 'Sweden' },
  { code: 'ch', name: 'Switzerland' },
  { code: 'sy', name: 'Syria' },
  { code: 'tw', name: 'Taiwan' },
  { code: 'tj', name: 'Tajikistan' },
  { code: 'tz', name: 'Tanzania' },
  { code: 'th', name: 'Thailand' },
  { code: 'tg', name: 'Togo' },
  { code: 'to', name: 'Tonga' },
  { code: 'tt', name: 'Trinidad and Tobago' },
  { code: 'tn', name: 'Tunisia' },
  { code: 'tr', name: 'Turkey' },
  { code: 'tm', name: 'Turkmenistan' },
  { code: 'tv', name: 'Tuvalu' },
  { code: 'ug', name: 'Uganda' },
  { code: 'ua', name: 'Ukraine' },
  { code: 'ae', name: 'United Arab Emirates' },
  { code: 'gb', name: 'United Kingdom' },
  { code: 'us', name: 'United States' },
  { code: 'uy', name: 'Uruguay' },
  { code: 'uz', name: 'Uzbekistan' },
  { code: 'vu', name: 'Vanuatu' },
  { code: 've', name: 'Venezuela' },
  { code: 'vn', name: 'Vietnam' },
  { code: 'ye', name: 'Yemen' },
  { code: 'zm', name: 'Zambia' },
  { code: 'zw', name: 'Zimbabwe' },
];

    // Daftar Provinsi / Negeri berdasarkan Negara Nusantara
    const PROVINCES_BY_COUNTRY = {
      id: [
        'Aceh', 'Bali', 'Banten', 'Bengkulu', 'DI Yogyakarta', 'DKI Jakarta',
'Gorontalo', 'Jambi', 'Jawa Barat', 'Jawa Tengah', 'Jawa Timur',
'Kalimantan Barat', 'Kalimantan Selatan', 'Kalimantan Tengah', 'Kalimantan Timur', 'Kalimantan Utara',
'Kepulauan Bangka Belitung', 'Kepulauan Riau', 'Lampung', 'Maluku', 'Maluku Utara',
'Nusa Tenggara Barat', 'Nusa Tenggara Timur', 'Papua', 'Papua Barat', 'Papua Barat Daya',
'Papua Pegunungan', 'Papua Selatan', 'Papua Tengah', 'Riau', 'Sulawesi Barat',
'Sulawesi Selatan', 'Sulawesi Tengah', 'Sulawesi Tenggara', 'Sulawesi Utara',
'Sumatera Barat', 'Sumatera Selatan', 'Sumatera Utara',
      ],
      my: [
        'Johor', 'Kedah', 'Kelantan', 'Melaka', 'Negeri Sembilan', 'Pahang',
        'Pulau Pinang', 'Perak', 'Perlis', 'Sabah', 'Sarawak', 'Selangor', 'Terengganu',
        'Wilayah Persekutuan Kuala Lumpur', 'Wilayah Persekutuan Labuan', 'Wilayah Persekutuan Putrajaya',
      ],
      bn: [
        'Brunei-Muara', 'Belait', 'Tutong', 'Temburong',
      ],
      sg: [
        'Central Region (Wilayah Tengah)',
        'East Region (Wilayah Timur)',
        'North Region (Wilayah Utara)',
        'North-East Region (Wilayah Timur Laut)',
        'West Region (Wilayah Barat)',
      ],
      th_south: [
        'Patani (Pattani)',
        'Menara (Narathiwat)',
        'Jala (Yala)',
        'Setul (Satun)',
        'Singgora (Songkhla)',
        'Bedelong (Phattalung)',
        'Terang (Trang)',
        'Ghraibi (Krabi)',
      ],
      tl: [
        'Aileu', 'Ainaro', 'Atauro', 'Baucau', 'Bobonaro', 'Covalima', 'Dili',
        'Ermera', 'Lautém', 'Liquiçá', 'Manatuto', 'Manufahi', 'Oecusse', 'Viqueque',
      ],
    };

    // Daftar Terstandar Suku-Suku di Nusantara (diurutkan otomatis A-Z)
    const NUSANTARA_TRIBES = [
      'Aceh', 'Alas', 'Alor', 'Ambon', 'Anak Dalam', 'Aneuk Jamee', 'Arab-Nusantara', 'Aru', 'Asmat', 'Atoni',
      'Baduy', 'Bajau', 'Bali', 'Banjar', 'Banten', 'Bantik', 'Batak Angkola', 'Batak Karo', 'Batak Mandailing',
      'Batak Pakpak', 'Batak Simalungun', 'Batak Toba', 'Bawean', 'Bengkulu', 'Besemah / Pasemah', 'Betawi', 'Bidayuh', 'Bima',
      'Bolaang Mongondow', 'Bugis', 'Bunak', 'Bungku', 'Buru', 'Buton',
      'Cia-Cia', 'Cirebon',
      'Dani', 'Dayak', 'Dayak Bakumpai', 'Dayak Benuaq', 'Dayak Iban', 'Dayak Kayan', 'Dayak Kanayatn', 'Dayak Kenyah',
      'Dayak Lundayeh', 'Dayak Ma\'anyan', 'Dayak Ngaju', 'Dayak Ot Danum', 'Dayak Punan', 'Dayak Tunjung',
      'Dompu', 'Dusun',
      'Ende', 'Enggano',
      'Fataluku', 'Flores',
      'Gayo', 'Gorontalo',
      'Halmahera',
      'India-Nusantara',
      'Jawa',
      'Kadazan-Dusun', 'Kaili', 'Kei', 'Kemak', 'Kerinci', 'Kluet', 'Komering', 'Konjo', 'Kulawi', 'Kutai',
      'Lamaholot', 'Lampung', 'Lani', 'Lio', 'Luwu',
      'Madura', 'Makasae', 'Makassar', 'Mamasa', 'Mambai', 'Mandar', 'Manggarai', 'Melayu', 'Melayu Bangka',
      'Melayu Belitung', 'Melayu Brunei', 'Melayu Deli', 'Melayu Jambi', 'Melayu Kedah', 'Melayu Kelantan',
      'Melayu Langkat', 'Melayu Pahang', 'Melayu Palembang', 'Melayu Patani', 'Melayu Perak', 'Melayu Pontianak',
      'Melayu Riau', 'Melayu Sambas', 'Melayu Sarawak', 'Melayu Selangor', 'Melayu Serdang', 'Melayu Setul (Satun)', 'Melayu Singapura',
      'Melayu Tamiang', 'Melayu Terengganu', 'Mentawai', 'Minahasa', 'Minangkabau', 'Mori', 'Muna', 'Murut',
      'Nagekeo', 'Ngada', 'Nias',
      'Ogan', 'Osing',
      'Pamona', 'Paser', 'Peranakan',
      'Rejang', 'Rote',
      'Sabu', 'Samin', 'Sangir', 'Sasak', 'Sekak', 'Semendo', 'Seram', 'Sikka', 'Simeulue', 'Solor',
      'Suku Laut', 'Sula', 'Sumba', 'Sumbawa', 'Sunda',
      'Talaud', 'Tanimbar', 'Tengger', 'Ternate', 'Tetun', 'Tidore', 'Tionghoa-Nusantara', 'Tobelo',
      'Tolaki', 'Tomini', 'Toraja',
      'Wolio',
    ].sort((a, b) => a.localeCompare(b, 'id'));

    /* ==========================================================================
       3. KAMUS MULTI-BAHASA (INDONESIA, MELAYU, ENGLISH)
       ========================================================================== */
    const TRANSLATIONS = {
      id: {
        backHome: 'Kembali ke Beranda',
        shuffleBtn: 'Acak Budaya',
        joinBadge: 'Bergabung dengan Serumpun',
        step1Title: 'Kenali asal-usulmu.',
        step1Subtitle: 'Setiap saudara memiliki latar belakang dan kisah yang berbeda. Ceritakan sedikit dari mana kamu berasal.',
        countryLabel: 'Negara Asal / Domisili',
        otherCountryLabel: 'Pilih Negara (Luar Nusantara)',
        provinceLabel: 'Provinsi / Negeri / Wilayah',
        dobLabel: 'Tanggal Lahir',
        requiredBadge: 'Wajib',
        optionalBadge: 'Opsional',
        selectCountryPlaceholder: 'Pilih negara kawasan Nusantara atau Lainnya...',
        searchGlobalPlaceholder: 'Cari dan pilih negara...',
        selectProvinceDisabled: 'Pilih negara terlebih dahulu',
        selectProvinceActive: 'Pilih provinsi / negeri...',
        provinceHelper: 'Pilihan provinsi/negeri menyesuaikan negara yang kamu pilih.',
        provinceOptionalHelper: 'Untuk negara di luar Nusantara, pengisian wilayah/state bersifat opsional.',
        tribeLabel: 'Suku Bangsa',
tribePlaceholder: 'Ketik nama suku (mis. Minangkabau, Sunda, Melayu Palembang)...',
tribeAddMorePlaceholder: 'Ketik untuk menambah suku ke-',
tribeMaxPlaceholder: 'Maksimal 3 suku telah dipilih',
tribeMultiCheckbox: 'Saya memiliki lebih dari satu keturunan suku (dapat mendata 2–3 suku)',
tribeHelperText: 'Pilih dari daftar suku Nusantara yang tersedia agar pendataan komunitas seragam.',
tribeOptionalHelper: 'Untuk negara di luar Nusantara, pengisian suku bersifat opsional.',
        dobPlaceholder: 'Pilih tanggal dari kalender (HH / BB / TTTT)',
        dobPrivacyNote: 'Hanya untuk statistik demografi komunitas dan tidak ditampilkan secara publik.',
        continueBtn: 'Lanjutkan',
        backStep1: 'Ubah data asal-usul',
        step2Title: 'Selamat datang, Saudara Serumpun!',
        step2Subtitle: 'Satu langkah lagi untuk terhubung dan bertukar wawasan budaya Nusantara.',
        nameLabel: 'Nama Tampilan',
        emailLabel: 'Alamat Email',
        passwordLabel: 'Kata Sandi',
        confirmPasswordLabel: 'Konfirmasi Kata Sandi',
        newsletterLabel: 'Saya bersedia menerima buletin sejarah, budaya, dan pembaruan komunitas Serumpun melalui email.',
        submitJoinBtn: 'Bergabung dengan Serumpun',
        termsNote: 'Dengan bergabung, kamu menyetujui Syarat & Ketentuan serta Kebijakan Privasi Serumpunologi.',
        alreadyHaveAccount: 'Sudah memiliki akun?',
        loginLinkText: 'Masuk (Log in)',
        loginBadge: 'Portal Anggota Serumpun',
        loginTitle: 'Selamat Datang Kembali!',
        loginSubtitle: 'Masuk untuk melanjutkan diskusi budaya, sejarah, dan jejaring Nusantara.',
        forgotPwd: 'Lupa kata sandi?',
        loginBtn: 'Masuk Sekarang',
        noAccountYet: 'Belum menjadi anggota Serumpun?',
        signupLinkText: 'Daftar sekarang',
        months: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
      },
      ms: {
        backHome: 'Kembali ke Laman Utama',
        shuffleBtn: 'Rawak Budaya',
        joinBadge: 'Sertai Komuniti Serumpun',
        step1Title: 'Kenali asal-usulmu.',
        step1Subtitle: 'Setiap saudara mempunyai latar belakang dan kisah yang berbeza. Kongsikan sedikit dari mana asalmu.',
        countryLabel: 'Negara Asal / Menetap',
        otherCountryLabel: 'Pilih Negara (Luar Nusantara)',
        provinceLabel: 'Negeri / Wilayah / Provinsi',
        dobLabel: 'Tarikh Lahir',
        requiredBadge: 'Wajib',
        optionalBadge: 'Pilihan',
        selectCountryPlaceholder: 'Pilih negara rantau Nusantara atau Lain-lain...',
        searchGlobalPlaceholder: 'Cari dan pilih negara...',
        selectProvinceDisabled: 'Pilih negara terlebih dahulu',
        selectProvinceActive: 'Pilih negeri / wilayah...',
        provinceHelper: 'Senarai negeri/wilayah bergantung pada negara yang dipilih.',
        provinceOptionalHelper: 'Bagi negara di luar Nusantara, ruangan negeri/wilayah adalah tidak wajib.',
        tribeLabel: 'Suku Bangsa / Etnik',
tribePlaceholder: 'Taip nama suku (cth. Minangkabau, Sunda, Melayu Palembang)...',
tribeAddMorePlaceholder: 'Taip untuk tambah suku ke-',
tribeMaxPlaceholder: 'Maksimum 3 suku telah dipilih',
tribeMultiCheckbox: 'Saya mempunyai lebih daripada satu keturunan suku (boleh daftar 2–3 suku)',
tribeHelperText: 'Pilih daripada senarai suku Nusantara sedia ada supaya data komuniti seragam.',
tribeOptionalHelper: 'Bagi negara di luar Nusantara, ruangan suku adalah tidak wajib.',
        dobPlaceholder: 'Pilih tarikh daripada kalendar (HH / BB / TTTT)',
        dobPrivacyNote: 'Hanya untuk statistik demografi komuniti dan tidak dipaparkan secara umum.',
        continueBtn: 'Teruskan',
        backStep1: 'Ubah maklumat asal-usul',
        step2Title: 'Selamat datang, Saudara Serumpun!',
        step2Subtitle: 'Satu langkah lagi untuk berhubung dan berkongsi khazanah budaya Nusantara.',
        nameLabel: 'Nama Paparan',
        emailLabel: 'Alamat E-mel',
        passwordLabel: 'Kata Laluan',
        confirmPasswordLabel: 'Sahkan Kata Laluan',
        newsletterLabel: 'Saya bersedia menerima buletin sejarah, budaya, dan perkembangan komuniti Serumpun melalui e-mel.',
        submitJoinBtn: 'Sertai Komuniti Serumpun',
        termsNote: 'Dengan menyertai, anda bersetuju dengan Terma & Syarat serta Dasar Privasi Serumpunologi.',
        alreadyHaveAccount: 'Sudah mempunyai akaun?',
        loginLinkText: 'Log masuk',
        loginBadge: 'Portal Ahli Serumpun',
        loginTitle: 'Selamat Kembali!',
        loginSubtitle: 'Log masuk untuk meneruskan perbincangan budaya, sejarah, dan jaringan Nusantara.',
        forgotPwd: 'Lupa kata laluan?',
        loginBtn: 'Log Masuk Sekarang',
        noAccountYet: 'Belum menjadi ahli Serumpun?',
        signupLinkText: 'Daftar sekarang',
        months: ['Januari', 'Februari', 'Mac', 'April', 'Mei', 'Jun', 'Julai', 'Ogos', 'September', 'Oktober', 'November', 'Disember'],
      },
      en: {
        backHome: 'Back to Homepage',
        shuffleBtn: 'Shuffle Culture',
        joinBadge: 'Join Serumpun Community',
        step1Title: 'Trace your roots.',
        step1Subtitle: 'Every member carries a unique heritage and story. Share a little about where you come from.',
        countryLabel: 'Country of Origin / Residence',
        otherCountryLabel: 'Select Country (Outside Nusantara)',
        provinceLabel: 'Province / State / Region',
        dobLabel: 'Date of Birth',
        requiredBadge: 'Required',
        optionalBadge: 'Optional',
        selectCountryPlaceholder: 'Select a Nusantara country or Other...',
        searchGlobalPlaceholder: 'Search and select a country...',
        selectProvinceDisabled: 'Please select a country first',
        selectProvinceActive: 'Select province / state...',
        provinceHelper: 'Province/state options dynamically adjust to your selected country.',
        provinceOptionalHelper: 'For countries outside Nusantara, state/region is optional.',
        tribeLabel: 'Ethnic Group / Suku',
tribePlaceholder: 'Type ethnic group (e.g. Minangkabau, Sunda, Melayu Palembang)...',
tribeAddMorePlaceholder: 'Type to add ethnic group #',
tribeMaxPlaceholder: 'Maximum of 3 ethnic groups selected',
tribeMultiCheckbox: 'I have mixed ethnic heritage (select 2–3 ethnic groups)',
tribeHelperText: 'Select from our standardized Nusantara ethnic list to keep community data consistent.',
tribeOptionalHelper: 'For countries outside Nusantara, ethnic group is optional.',
dobPlaceholder: 'Select date from calendar (DD / MM / YYYY)',
        dobPrivacyNote: 'Used strictly for community demographics and never displayed publicly.',
        continueBtn: 'Continue',
        backStep1: 'Edit origin details',
        step2Title: 'Welcome, Kin of Nusantara!',
        step2Subtitle: 'One final step to connect and explore shared heritage across the region.',
        nameLabel: 'Display Name',
        emailLabel: 'Email Address',
        passwordLabel: 'Password',
        confirmPasswordLabel: 'Confirm Password',
        newsletterLabel: 'I would like to receive history, culture, and Serumpun community updates via email.',
        submitJoinBtn: 'Join Serumpun',
        termsNote: 'By joining, you agree to Serumpunologi Terms of Service and Privacy Policy.',
        alreadyHaveAccount: 'Already have an account?',
        loginLinkText: 'Log in',
        loginBadge: 'Serumpun Member Portal',
        loginTitle: 'Welcome Back!',
        loginSubtitle: 'Sign in to continue exploring Nusantara history, culture, and community discussions.',
        forgotPwd: 'Forgot password?',
        loginBtn: 'Log In Now',
        noAccountYet: 'Not a Serumpun member yet?',
        signupLinkText: 'Sign up now',
        months: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
      },
    };

    /* ==========================================================================
       4. STATE APLIKASI
       ========================================================================== */
    const state = {
      lang: 'id',
      selectedNusantaraCountry: null, // objek dari NUSANTARA_COUNTRIES
      selectedGlobalCountry: null,    // objek dari GLOBAL_COUNTRIES jika isOther = true
      selectedProvince: '',
      selectedTribes: [],             // array string nama suku terstandar (maks 1 atau 3)
      allowMultiTribe: false,         // status checklist keturunan campuran (2-3 suku)
      dob: null, // { year, month (0-11), day }
      calViewYear: 2000,
      calViewMonth: 0,
      currentGalleryIndex: 0,
      shuffledQueue: [],
    };

    /* ==========================================================================
       5. LOGIKA GALERI 10 GAMBAR ACAK (RANDOM STARTING IMAGE & NON-REPEATING)
       ========================================================================== */
    function buildShuffledIndices(excludeIndex = -1) {
      const indices = CULTURAL_GALLERY.map((_, idx) => idx);
      for (let i = indices.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [indices[i], indices[j]] = [indices[j], indices[i]];
      }
      // Pastikan gambar pertama dari antrean baru tidak sama persis dengan gambar terakhir tampil
      if (excludeIndex !== -1 && indices[0] === excludeIndex && indices.length > 1) {
        [indices[0], indices[1]] = [indices[1], indices[0]];
      }
      return indices;
    }

    function initRandomGallery() {
      const stage = document.getElementById('galleryStage');
      const dotsContainer = document.getElementById('galleryDots');

      // Render semua 10 slide ke DOM
      stage.innerHTML = CULTURAL_GALLERY.map(
        (item, idx) => `
          <img
            src="${item.imageUrl}"
            alt="${item.title}"
            data-gallery-idx="${idx}"
            class="gallery-slide absolute inset-0 h-full w-full object-cover"
          />
        `
      ).join('');

      dotsContainer.innerHTML = CULTURAL_GALLERY.map(
        (_, idx) => `
          <span
            data-dot-idx="${idx}"
            class="h-1.5 w-1.5 rounded-full bg-white/30 transition-all duration-300"
          ></span>
        `
      ).join('');

      // Acak urutan awal sehingga pengunjung berbeda selalu mendapat starting image acak!
      state.shuffledQueue = buildShuffledIndices();
      const firstIndex = state.shuffledQueue.shift();
      showGallerySlide(firstIndex);

      // Berganti otomatis setiap 6.5 detik dengan urutan acak
      setInterval(() => {
        nextRandomSlide();
      }, 6500);
    }

    function nextRandomSlide() {
      if (state.shuffledQueue.length === 0) {
        state.shuffledQueue = buildShuffledIndices(state.currentGalleryIndex);
      }
      const nextIdx = state.shuffledQueue.shift();
      showGallerySlide(nextIdx);
    }

    function showGallerySlide(index) {
      state.currentGalleryIndex = index;
      const item = CULTURAL_GALLERY[index];
      if (!item) return;

      // Sinkronkan gambar aktif dengan indeks yang sama
      document.querySelectorAll('.gallery-slide').forEach((imgEl) => {
        const imgIdx = Number(imgEl.getAttribute('data-gallery-idx'));
        imgEl.classList.toggle('is-active', imgIdx === index);
      });

      // Sinkronkan indikator titik
      document.querySelectorAll('[data-dot-idx]').forEach((dotEl) => {
        const dotIdx = Number(dotEl.getAttribute('data-dot-idx'));
        if (dotIdx === index) {
          dotEl.classList.remove('w-1.5', 'bg-white/30');
          dotEl.classList.add('w-5', 'bg-serumpun-yellow');
        } else {
          dotEl.classList.remove('w-5', 'bg-serumpun-yellow');
          dotEl.classList.add('w-1.5', 'bg-white/30');
        }
      });

      // Sinkronkan judul dan caption agar selalu cocok dengan gambar aktif
      const titleEl = document.getElementById('galleryTitle');
const captionEl = document.getElementById('galleryCaption');
const creditEl = document.getElementById('galleryCredit');

if (titleEl) titleEl.textContent = item.title;
if (captionEl) captionEl.textContent = item.caption;
if (creditEl) creditEl.textContent = item.credit || '';
    }

    /* ==========================================================================
       6. DROPDOWN NEGARA NUSANTARA, NEGARA DUNIA (SEARCHABLE), & PROVINSI
       ========================================================================== */
    function renderNusantaraCountryMenu() {
      const menu = document.getElementById('nusantaraCountryMenu');
      const lang = state.lang;

      menu.innerHTML = NUSANTARA_COUNTRIES.map((country) => {
        const isSelected = state.selectedNusantaraCountry?.code === country.code;
        const flagHTML = country.flagUrl
          ? `<img src="${country.flagUrl}" alt="${country.name[lang]}" class="h-4 w-6 shrink-0 rounded-[2px] object-cover shadow-2xs" />`
          : `<span class="flex h-4 w-6 shrink-0 items-center justify-center rounded-[2px] bg-serumpun-dark text-[11px] text-serumpun-yellow">🌐</span>`;

        return `
          <button
            type="button"
            data-country-code="${country.code}"
            class="nusantara-country-item flex w-full items-center justify-between rounded-lg px-3 py-2.5 text-left transition ${
              isSelected ? 'bg-serumpun-parchment font-bold text-serumpun-dark' : 'hover:bg-serumpun-parchment/60'
            } ${country.isOther ? 'mt-1 border-t border-kelabu-5 pt-2.5' : ''}"
          >
            <div class="flex items-center gap-3">
              ${flagHTML}
              <div>
                <div class="text-sm font-semibold text-serumpun-dark">${country.name[lang]}</div>
                <div class="text-[11px] text-kelabu-3">${country.subtitle[lang]}</div>
              </div>
            </div>
            ${isSelected ? '<span class="text-xs font-bold text-hijau-1">✓</span>' : ''}
          </button>
        `;
      }).join('');

      menu.querySelectorAll('.nusantara-country-item').forEach((btn) => {
        btn.addEventListener('click', () => {
          const code = btn.getAttribute('data-country-code');
          const chosen = NUSANTARA_COUNTRIES.find((c) => c.code === code);
          selectNusantaraCountry(chosen);
          menu.classList.add('hidden');
        });
      });
    }

    function selectNusantaraCountry(country) {
      state.selectedNusantaraCountry = country;
      state.selectedGlobalCountry = null;
      state.selectedProvince = '';

      const lang = state.lang;
      const display = document.getElementById('selectedCountryDisplay');
      const flagHTML = country.flagUrl
        ? `<img src="${country.flagUrl}" alt="${country.name[lang]}" class="h-4 w-6 rounded-[2px] object-cover shadow-2xs" />`
        : `<span class="flex h-4 w-6 items-center justify-center rounded-[2px] bg-serumpun-dark text-[11px] text-serumpun-yellow">🌐</span>`;

      display.classList.remove('text-kelabu-3');
      display.classList.add('text-serumpun-dark', 'font-semibold');
      display.innerHTML = `${flagHTML}<span>${country.name[lang]}</span>`;

      document.getElementById('countryError').classList.add('hidden');

      const otherSection = document.getElementById('otherCountrySection');
      const provDropdownWrap = document.getElementById('provinceDropdownWrapper');
      const optRegionWrap = document.getElementById('optionalRegionInputWrapper');
      const reqBadge = document.getElementById('provinceRequirementBadge');

      if (country.isOther) {
        // Munculkan searchable dropdown negara global + ubah wilayah menjadi opsional
        otherSection.classList.remove('hidden');
        provDropdownWrap.classList.add('hidden');
        optRegionWrap.classList.remove('hidden');

        reqBadge.textContent = TRANSLATIONS[lang].optionalBadge;
        reqBadge.className = 'rounded bg-kelabu-5 px-1.5 py-0.5 text-[10px] font-bold text-kelabu-2';
        helperText.textContent = TRANSLATIONS[lang].provinceOptionalHelper;

        // Reset global country display
        const globalDisplay = document.getElementById('selectedGlobalCountryDisplay');
        globalDisplay.className = 'flex items-center gap-3 text-kelabu-3';
        globalDisplay.innerHTML = `<span>${TRANSLATIONS[lang].searchGlobalPlaceholder}</span>`;
        document.getElementById('optionalRegionInput').value = '';
      } else {
        // Sembunyikan global country + aktifkan dropdown provinsi wajib
        otherSection.classList.add('hidden');
        provDropdownWrap.classList.remove('hidden');
        optRegionWrap.classList.add('hidden');

        reqBadge.textContent = TRANSLATIONS[lang].requiredBadge;
        reqBadge.className = 'rounded bg-serumpun-yellow/40 px-1.5 py-0.5 text-[10px] font-bold text-serumpun-dark';

        const provBtn = document.getElementById('provinceDropdownBtn');
        provBtn.disabled = false;
        const provDisplay = document.getElementById('selectedProvinceDisplay');
        provDisplay.textContent = TRANSLATIONS[lang].selectProvinceActive;
        provDisplay.classList.add('text-kelabu-3');
        provDisplay.classList.remove('text-serumpun-dark', 'font-semibold');

        renderProvinceList('');
      }

      updateTribeRequirementUI();
      renderNusantaraCountryMenu();
    }

    function renderGlobalCountryList(filterText = '') {
      const listEl = document.getElementById('globalCountryList');
      const query = filterText.trim().toLowerCase();
      const filtered = GLOBAL_COUNTRIES.filter((c) => c.name.toLowerCase().includes(query));

      if (filtered.length === 0) {
        listEl.innerHTML = `<div class="px-3 py-4 text-center text-xs text-kelabu-3">Negara tidak ditemukan</div>`;
        return;
      }

      listEl.innerHTML = filtered
        .map((c) => {
          const isSelected = state.selectedGlobalCountry?.code === c.code;
          return `
            <button
              type="button"
              data-global-code="${c.code}"
              class="global-country-item flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-sm transition ${
                isSelected ? 'bg-serumpun-parchment font-bold text-serumpun-dark' : 'hover:bg-serumpun-parchment/60'
              }"
            >
              <span class="flex items-center gap-2.5">
                <img src="https://flagcdn.com/w40/${c.code}.png" alt="${c.name}" class="h-3.5 w-5 rounded-[2px] object-cover shadow-2xs" />
                <span>${c.name}</span>
              </span>
              ${isSelected ? '<span class="text-xs font-bold text-hijau-1">✓</span>' : ''}
            </button>
          `;
        })
        .join('');

      listEl.querySelectorAll('.global-country-item').forEach((btn) => {
        btn.addEventListener('click', () => {
          const code = btn.getAttribute('data-global-code');
          const chosen = GLOBAL_COUNTRIES.find((item) => item.code === code);
          state.selectedGlobalCountry = chosen;

          const display = document.getElementById('selectedGlobalCountryDisplay');
          display.className = 'flex items-center gap-2.5 font-semibold text-serumpun-dark';
          display.innerHTML = `
            <img src="https://flagcdn.com/w40/${chosen.code}.png" alt="${chosen.name}" class="h-4 w-6 rounded-[2px] object-cover shadow-2xs" />
            <span>${chosen.name}</span>
          `;

          document.getElementById('otherCountryError').classList.add('hidden');
          document.getElementById('globalCountryMenu').classList.add('hidden');
        });
      });
    }

    function renderProvinceList(filterText = '') {
      const listEl = document.getElementById('provinceList');
      const code = state.selectedNusantaraCountry?.code;
      if (!code || !PROVINCES_BY_COUNTRY[code]) return;

      const query = filterText.trim().toLowerCase();
      const provinces = PROVINCES_BY_COUNTRY[code].filter((p) => p.toLowerCase().includes(query));

      if (provinces.length === 0) {
        listEl.innerHTML = `<div class="px-3 py-4 text-center text-xs text-kelabu-3">Wilayah tidak ditemukan</div>`;
        return;
      }

      listEl.innerHTML = provinces
        .map((prov) => {
          const isSelected = state.selectedProvince === prov;
          return `
            <button
              type="button"
              data-prov-name="${prov}"
              class="province-item flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-sm transition ${
                isSelected ? 'bg-serumpun-parchment font-bold text-serumpun-dark' : 'hover:bg-serumpun-parchment/60'
              }"
            >
              <span>${prov}</span>
              ${isSelected ? '<span class="text-xs font-bold text-hijau-1">✓</span>' : ''}
            </button>
          `;
        })
        .join('');

      listEl.querySelectorAll('.province-item').forEach((btn) => {
        btn.addEventListener('click', () => {
          state.selectedProvince = btn.getAttribute('data-prov-name');
          const provDisplay = document.getElementById('selectedProvinceDisplay');
          provDisplay.textContent = state.selectedProvince;
          provDisplay.classList.remove('text-kelabu-3');
          provDisplay.classList.add('text-serumpun-dark', 'font-semibold');

          document.getElementById('provinceError').classList.add('hidden');
          document.getElementById('provinceDropdownMenu').classList.add('hidden');
        });
      });
    }

    /* ==========================================================================
       6B. PENCARIAN & AUTOFILL SUKU BANGSA (A-Z, BOLD MATCH, & MULTI-TRIBE)
       ========================================================================== */
    function escapeHTML(str) {
      return str.replace(/[&<>"']/g, (ch) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
      }[ch]));
    }

    // Menebalkan (bold) hanya bagian teks yang cocok dengan ketikan pengunjung
    function highlightMatchedText(tribeName, query) {
      const cleanQuery = query.trim();
      if (!cleanQuery) {
        return `<span class="font-normal">${escapeHTML(tribeName)}</span>`;
      }
      const escapedQuery = cleanQuery.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
      const regex = new RegExp(`(${escapedQuery})`, 'gi');
      const parts = tribeName.split(regex);

      return parts
        .map((part) => {
          if (part.toLowerCase() === cleanQuery.toLowerCase()) {
            return `<strong class="font-extrabold text-serumpun-dark bg-serumpun-yellow/45 rounded-[2px] px-[1px]">${escapeHTML(part)}</strong>`;
          }
          return `<span class="font-normal text-serumpun-middark">${escapeHTML(part)}</span>`;
        })
        .join('');
    }

    function updateTribeRequirementUI() {
      const lang = state.lang;
      const badge = document.getElementById('tribeRequirementBadge');
      const helper = document.getElementById('tribeHelperText');
      const isOptional = Boolean(state.selectedNusantaraCountry?.isOther);

      if (isOptional) {
        badge.textContent = TRANSLATIONS[lang].optionalBadge;
        badge.className = 'rounded bg-kelabu-5 px-1.5 py-0.5 text-[10px] font-bold text-kelabu-2';
        helper.textContent = TRANSLATIONS[lang].tribeOptionalHelper;
        document.getElementById('tribeError').classList.add('hidden');
      } else {
        badge.textContent = TRANSLATIONS[lang].requiredBadge;
        badge.className = 'rounded bg-serumpun-yellow/40 px-1.5 py-0.5 text-[10px] font-bold text-serumpun-dark';
        helper.textContent = TRANSLATIONS[lang].tribeHelperText;
      }
    }

    function renderSelectedTribes() {
      const container = document.getElementById('selectedTribesContainer');
      const input = document.getElementById('tribeSearchInput');
      const countBadge = document.getElementById('tribeCountBadge');
      const dict = TRANSLATIONS[state.lang];
      const maxAllowed = state.allowMultiTribe ? 3 : 1;

      container.innerHTML = state.selectedTribes
        .map(
          (tribe, idx) => `
            <span class="inline-flex items-center gap-1.5 rounded-lg bg-serumpun-dark px-2.5 py-1 text-xs font-semibold text-white shadow-2xs">
              ${state.allowMultiTribe ? `<span class="text-[10px] font-bold text-serumpun-yellow">${idx + 1}.</span>` : ''}
              <span>${escapeHTML(tribe)}</span>
              <button
                type="button"
                data-remove-tribe="${escapeHTML(tribe)}"
                aria-label="Hapus suku ${escapeHTML(tribe)}"
                class="ml-0.5 flex h-4 w-4 items-center justify-center rounded-full text-white/75 transition hover:bg-white/20 hover:text-serumpun-yellow"
              >
                ×
              </button>
            </span>
          `
        )
        .join('');

      container.querySelectorAll('[data-remove-tribe]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
          e.stopPropagation();
          const targetTribe = btn.getAttribute('data-remove-tribe');
          state.selectedTribes = state.selectedTribes.filter((t) => t !== targetTribe);
          renderSelectedTribes();
          input.focus();
          renderTribeSuggestions(input.value);
        });
      });

      // Atur badge counter & placeholder input sesuai jumlah suku terpilih
      if (state.allowMultiTribe) {
        countBadge.classList.remove('hidden');
        countBadge.textContent = `${state.selectedTribes.length}/3`;
      } else {
        countBadge.classList.add('hidden');
      }

      if (state.selectedTribes.length >= maxAllowed) {
        input.disabled = true;
        input.value = '';
        input.placeholder = state.allowMultiTribe ? dict.tribeMaxPlaceholder : '';
        if (!state.allowMultiTribe) {
          input.classList.add('hidden');
        }
      } else {
        input.disabled = false;
        input.classList.remove('hidden');
        if (state.selectedTribes.length === 0) {
          input.placeholder = dict.tribePlaceholder;
        } else {
          input.placeholder = `${dict.tribeAddMorePlaceholder}${state.selectedTribes.length + 1}...`;
        }
      }
    }

    function renderTribeSuggestions(query = '') {
      const menu = document.getElementById('tribeAutocompleteMenu');
      const maxAllowed = state.allowMultiTribe ? 3 : 1;

      if (state.selectedTribes.length >= maxAllowed) {
        menu.classList.add('hidden');
        return;
      }

      const normalizedQuery = query.trim().toLowerCase();

      // Filter substring di seluruh bagian nama suku, lalu wajib urut A -> Z
      const matches = NUSANTARA_TRIBES.filter((tribe) => {
        if (state.selectedTribes.includes(tribe)) return false;
        if (!normalizedQuery) return true;
        return tribe.toLowerCase().includes(normalizedQuery);
      }).sort((a, b) => a.localeCompare(b, 'id'));

      if (matches.length === 0) {
        menu.innerHTML = `
          <div class="px-3 py-3 text-center text-xs text-kelabu-3">
            Suku "${escapeHTML(query.trim())}" tidak ditemukan dalam daftar baku Nusantara.
          </div>
        `;
        menu.classList.remove('hidden');
        return;
      }

      menu.innerHTML = matches
        .map(
          (tribe) => `
            <button
              type="button"
              data-tribe-option="${escapeHTML(tribe)}"
              class="tribe-option-btn flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-sm transition hover:bg-serumpun-parchment focus:bg-serumpun-parchment focus:outline-none"
            >
              <span>${highlightMatchedText(tribe, query)}</span>
              <span class="text-[11px] font-medium text-kelabu-3">+ Pilih</span>
            </button>
          `
        )
        .join('');

      menu.classList.remove('hidden');

      menu.querySelectorAll('.tribe-option-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          const chosenTribe = btn.getAttribute('data-tribe-option');
          selectTribe(chosenTribe);
        });
      });
    }

    function selectTribe(tribeName) {
      const maxAllowed = state.allowMultiTribe ? 3 : 1;
      if (state.selectedTribes.includes(tribeName) || state.selectedTribes.length >= maxAllowed) return;

      state.selectedTribes.push(tribeName);
      const input = document.getElementById('tribeSearchInput');
      input.value = '';
      document.getElementById('tribeError').classList.add('hidden');

      renderSelectedTribes();

      if (state.selectedTribes.length < maxAllowed) {
        input.focus();
        renderTribeSuggestions('');
      } else {
        document.getElementById('tribeAutocompleteMenu').classList.add('hidden');
      }
    }

    /* ==========================================================================
       7. KALENDER TANGGAL LAHIR INTERAKTIF (FAST YEAR & MONTH PICKER)
       ========================================================================== */
    function initDatePicker() {
      const monthSelect = document.getElementById('calMonthSelect');
      const yearSelect = document.getElementById('calYearSelect');

      // Isi tahun dari 2014 mundur ke 1940 agar cepat dipilih
      const currentYear = 2026;
      const maxBirthYear = currentYear - 12;
      let yearOptions = '';
      for (let y = maxBirthYear; y >= 1940; y--) {
        yearOptions += `<option value="${y}" ${y === state.calViewYear ? 'selected' : ''}>${y}</option>`;
      }
      yearSelect.innerHTML = yearOptions;

      renderCalendarMonthOptions();
      renderCalendarDays();

      monthSelect.addEventListener('change', (e) => {
        state.calViewMonth = Number(e.target.value);
        renderCalendarDays();
      });

      yearSelect.addEventListener('change', (e) => {
        state.calViewYear = Number(e.target.value);
        renderCalendarDays();
      });
    }

    function renderCalendarMonthOptions() {
      const monthSelect = document.getElementById('calMonthSelect');
      const months = TRANSLATIONS[state.lang].months;
      monthSelect.innerHTML = months
        .map((m, idx) => `<option value="${idx}" ${idx === state.calViewMonth ? 'selected' : ''}>${m}</option>`)
        .join('');
    }

    function renderCalendarDays() {
      const grid = document.getElementById('calDaysGrid');
      const year = state.calViewYear;
      const month = state.calViewMonth;

      const firstDayOfWeek = new Date(year, month, 1).getDay();
      const daysInMonth = new Date(year, month + 1, 0).getDate();

      let cells = '';
      for (let i = 0; i < firstDayOfWeek; i++) {
        cells += `<span></span>`;
      }

      for (let day = 1; day <= daysInMonth; day++) {
        const isSelected =
          state.dob &&
          state.dob.year === year &&
          state.dob.month === month &&
          state.dob.day === day;

        cells += `
          <button
            type="button"
            data-cal-day="${day}"
            class="cal-day-btn flex h-8 w-8 items-center justify-center rounded-lg text-xs font-medium transition ${
              isSelected
                ? 'bg-serumpun-dark font-bold text-serumpun-yellow shadow-xs'
                : 'text-serumpun-dark hover:bg-serumpun-parchment'
            }"
          >
            ${day}
          </button>
        `;
      }

      grid.innerHTML = cells;

      grid.querySelectorAll('.cal-day-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          const day = Number(btn.getAttribute('data-cal-day'));
          state.dob = { year, month, day };
          updateDobDisplay();
          renderCalendarDays();
          document.getElementById('dobError').classList.add('hidden');
          document.getElementById('dobCalendarPopover').classList.add('hidden');
        });
      });
    }

    function updateDobDisplay() {
      if (!state.dob) return;
      const { day, month, year } = state.dob;
      const monthName = TRANSLATIONS[state.lang].months[month];
      const dd = String(day).padStart(2, '0');
      const displayEl = document.getElementById('dobDisplayValue');
      displayEl.textContent = `${dd} ${monthName} ${year}`;
      displayEl.classList.remove('text-kelabu-3');
      displayEl.classList.add('text-serumpun-dark', 'font-semibold');
    }

    /* ==========================================================================
       8. MULTI-BAHASA SWITCHER (INDONESIA, MELAYU, ENGLISH)
       ========================================================================== */
    function applyLanguage(langCode) {
      state.lang = langCode;
      const dict = TRANSLATIONS[langCode];

      document.querySelectorAll('[data-i18n]').forEach((el) => {
        const key = el.getAttribute('data-i18n');
        if (dict[key]) {
          el.textContent = dict[key];
        }
      });

      // Update label dropdown bahasa di top bar
      const langMeta = {
        id: { label: 'Indonesia', flag: 'https://flagcdn.com/w40/id.png' },
        ms: { label: 'Melayu', flag: 'https://flagcdn.com/w40/my.png' },
        en: { label: 'English', flag: 'https://flagcdn.com/w40/gb.png' },
      };

      document.getElementById('currentLangLabel').textContent = langMeta[langCode].label;
      document.getElementById('currentLangFlag').src = langMeta[langCode].flag;

      document.querySelectorAll('.lang-option').forEach((opt) => {
        const isCurrent = opt.getAttribute('data-lang') === langCode;
        opt.querySelector('.lang-check').classList.toggle('hidden', !isCurrent);
        opt.classList.toggle('font-semibold', isCurrent);
      });

      renderNusantaraCountryMenu();
      renderCalendarMonthOptions();
      updateTribeRequirementUI();
      renderSelectedTribes();
      if (state.dob) updateDobDisplay();

      if (state.selectedNusantaraCountry) {
        const c = state.selectedNusantaraCountry;
        const display = document.getElementById('selectedCountryDisplay');
        const flagHTML = c.flagUrl
          ? `<img src="${c.flagUrl}" alt="${c.name[langCode]}" class="h-4 w-6 rounded-[2px] object-cover shadow-2xs" />`
          : `<span class="flex h-4 w-6 items-center justify-center rounded-[2px] bg-serumpun-dark text-[11px] text-serumpun-yellow">🌐</span>`;
        display.innerHTML = `${flagHTML}<span>${c.name[langCode]}</span>`;
      }
    }

    /* ==========================================================================
       9. INISIALISASI EVENT LISTENERS & VALIDASI FORM
       ========================================================================== */
    document.addEventListener('DOMContentLoaded', () => {
      const initialMode = document.body.getAttribute('data-initial-mode') || 'register';
if (initialMode === 'login') {
  document.getElementById('signupContainer').classList.add('hidden');
  document.getElementById('loginContainer').classList.remove('hidden');
}
      initRandomGallery();
      renderNusantaraCountryMenu();
      renderGlobalCountryList('');
      renderSelectedTribes();
      initDatePicker();

      // Tombol Acak Galeri Manual
      document.getElementById('shuffleGalleryBtn').addEventListener('click', nextRandomSlide);

      // Helper tutup semua popover dropdown saat klik di luar
      const closeAllPopovers = () => {
        document.getElementById('langDropdownMenu').classList.add('hidden');
        document.getElementById('nusantaraCountryMenu').classList.add('hidden');
        document.getElementById('globalCountryMenu').classList.add('hidden');
        document.getElementById('provinceDropdownMenu').classList.add('hidden');
        document.getElementById('tribeAutocompleteMenu').classList.add('hidden');
        document.getElementById('dobCalendarPopover').classList.add('hidden');
      };

      document.addEventListener('click', (e) => {
        if (!e.target.closest('#langDropdownWrapper')) {
          document.getElementById('langDropdownMenu').classList.add('hidden');
        }
        if (!e.target.closest('#nusantaraCountryWrapper')) {
          document.getElementById('nusantaraCountryMenu').classList.add('hidden');
        }
        if (!e.target.closest('#globalCountryWrapper')) {
          document.getElementById('globalCountryMenu').classList.add('hidden');
        }
        if (!e.target.closest('#provinceDropdownWrapper')) {
          document.getElementById('provinceDropdownMenu').classList.add('hidden');
        }
        if (!e.target.closest('#tribeAutocompleteWrapper')) {
          document.getElementById('tribeAutocompleteMenu').classList.add('hidden');
        }
        if (!e.target.closest('#dobCalendarWrapper')) {
          document.getElementById('dobCalendarPopover').classList.add('hidden');
        }
      });

      // Toggle Dropdown Bahasa
      document.getElementById('langDropdownBtn').addEventListener('click', (e) => {
        e.stopPropagation();
        const menu = document.getElementById('langDropdownMenu');
        const isHidden = menu.classList.contains('hidden');
        closeAllPopovers();
        if (isHidden) menu.classList.remove('hidden');
      });

      document.querySelectorAll('.lang-option').forEach((btn) => {
        btn.addEventListener('click', () => {
          applyLanguage(btn.getAttribute('data-lang'));
          document.getElementById('langDropdownMenu').classList.add('hidden');
        });
      });

      // Toggle Dropdown Negara Nusantara
      document.getElementById('nusantaraCountryBtn').addEventListener('click', (e) => {
        e.stopPropagation();
        const menu = document.getElementById('nusantaraCountryMenu');
        const isHidden = menu.classList.contains('hidden');
        closeAllPopovers();
        if (isHidden) menu.classList.remove('hidden');
      });

      // Toggle Searchable Dropdown Negara Global (Luar Nusantara)
      document.getElementById('globalCountryBtn').addEventListener('click', (e) => {
        e.stopPropagation();
        const menu = document.getElementById('globalCountryMenu');
        const isHidden = menu.classList.contains('hidden');
        closeAllPopovers();
        if (isHidden) {
          menu.classList.remove('hidden');
          document.getElementById('globalCountrySearchInput').focus();
        }
      });

      document.getElementById('globalCountrySearchInput').addEventListener('input', (e) => {
        renderGlobalCountryList(e.target.value);
      });

      // Toggle Dropdown Provinsi / Negeri
      document.getElementById('provinceDropdownBtn').addEventListener('click', (e) => {
        e.stopPropagation();
        if (e.currentTarget.disabled) return;
        const menu = document.getElementById('provinceDropdownMenu');
        const isHidden = menu.classList.contains('hidden');
        closeAllPopovers();
        if (isHidden) {
          menu.classList.remove('hidden');
          document.getElementById('provinceSearchInput').focus();
        }
      });

      document.getElementById('provinceSearchInput').addEventListener('input', (e) => {
        renderProvinceList(e.target.value);
      });

      // Pencarian & Autofill Suku Bangsa
      const tribeInput = document.getElementById('tribeSearchInput');
      const tribeInputBox = document.getElementById('tribeInputBox');

      tribeInputBox.addEventListener('click', () => {
        if (!tribeInput.disabled) {
          tribeInput.focus();
          renderTribeSuggestions(tribeInput.value);
        }
      });

      tribeInput.addEventListener('focus', () => {
        closeAllPopovers();
        renderTribeSuggestions(tribeInput.value);
      });

      tribeInput.addEventListener('input', (e) => {
        renderTribeSuggestions(e.target.value);
      });

      // Dukungan tombol Enter untuk autofill hasil teratas
      tribeInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
          e.preventDefault();
          const firstOption = document.querySelector('#tribeAutocompleteMenu .tribe-option-btn');
          if (firstOption) {
            selectTribe(firstOption.getAttribute('data-tribe-option'));
          }
        }
      });

      // Checklist Keturunan 2-3 Suku
      document.getElementById('multiTribeCheckbox').addEventListener('change', (e) => {
        state.allowMultiTribe = e.target.checked;
        if (!state.allowMultiTribe && state.selectedTribes.length > 1) {
          state.selectedTribes = [state.selectedTribes[0]];
        }
        renderSelectedTribes();
        if (!tribeInput.disabled) {
          tribeInput.focus();
          renderTribeSuggestions(tribeInput.value);
        }
      });

      // Toggle Kalender Tanggal Lahir
      document.getElementById('dobTriggerBtn').addEventListener('click', (e) => {
        e.stopPropagation();
        const popover = document.getElementById('dobCalendarPopover');
        const isHidden = popover.classList.contains('hidden');
        closeAllPopovers();
        if (isHidden) popover.classList.remove('hidden');
      });

      // Validasi & Lanjut dari Tahap 1 ke Tahap 2
      document.getElementById('signupStep1Form').addEventListener('submit', (e) => {
        e.preventDefault();
        let valid = true;

        const countryErr = document.getElementById('countryError');
        const otherCountryErr = document.getElementById('otherCountryError');
        const provErr = document.getElementById('provinceError');
        const tribeErr = document.getElementById('tribeError');
        const dobErr = document.getElementById('dobError');

        countryErr.classList.add('hidden');
        otherCountryErr.classList.add('hidden');
        provErr.classList.add('hidden');
        tribeErr.classList.add('hidden');
        dobErr.classList.add('hidden');

        if (!state.selectedNusantaraCountry) {
          countryErr.textContent = 'Silakan pilih negara asalmu terlebih dahulu.';
          countryErr.classList.remove('hidden');
          valid = false;
        } else if (state.selectedNusantaraCountry.isOther && !state.selectedGlobalCountry) {
          otherCountryErr.textContent = 'Silakan cari dan pilih negara asalmu dari daftar.';
          otherCountryErr.classList.remove('hidden');
          valid = false;
        }

        // Provinsi wajib HANYA jika memilih negara Nusantara (bukan Lainnya)
        if (state.selectedNusantaraCountry && !state.selectedNusantaraCountry.isOther && !state.selectedProvince) {
          provErr.textContent = 'Provinsi / Negeri wajib dipilih untuk wilayah Nusantara.';
          provErr.classList.remove('hidden');
          valid = false;
        }

        // Suku wajib HANYA untuk negara-negara Nusantara (opsional untuk Lainnya)
        const isTribeRequired = !state.selectedNusantaraCountry?.isOther;
        if (isTribeRequired && state.selectedTribes.length === 0) {
          tribeErr.textContent = 'Silakan pilih minimal 1 suku bangsa dari daftar Nusantara.';
          tribeErr.classList.remove('hidden');
          valid = false;
        }

        if (!state.dob) {
          dobErr.textContent = 'Silakan pilih tanggal lahirmu dari kalender.';
          dobErr.classList.remove('hidden');
          valid = false;
        }

        if (!valid) return;

        // Siapkan ringkasan Tahap 1 di atas Tahap 2
        const countryLabel = state.selectedNusantaraCountry.isOther
          ? state.selectedGlobalCountry.name
          : state.selectedNusantaraCountry.name[state.lang];

        const regionLabel = state.selectedNusantaraCountry.isOther
          ? document.getElementById('optionalRegionInput').value.trim()
          : state.selectedProvince;

        const tribesLabel = state.selectedTribes.join(', ');

        const summaryPill = document.getElementById('step1SummaryPill');
        summaryPill.innerHTML = `
          <span class="font-bold text-serumpun-dark">📍 ${countryLabel}${regionLabel ? `, ${regionLabel}` : ''}</span>
          ${tribesLabel ? `<span class="text-kelabu-3">&bull;</span><span class="font-semibold text-serumpun-dark">🌿 ${escapeHTML(tribesLabel)}</span>` : ''}
          <span class="text-kelabu-3">&bull;</span>
          <span class="text-kelabu-2">🎂 ${document.getElementById('dobDisplayValue').textContent}</span>
        `;

        // Transisi ke Tahap 2
        document.getElementById('signupStep1Form').classList.add('hidden');
        document.getElementById('signupStep2Form').classList.remove('hidden');
        document.getElementById('stepIndicatorText').textContent = 'Tahap 2 dari 2';
        document.getElementById('stepProgressBar').classList.replace('w-1/2', 'w-full');
      });

      // Kembali dari Tahap 2 ke Tahap 1
      document.getElementById('backToStep1Btn').addEventListener('click', () => {
        document.getElementById('signupStep2Form').classList.add('hidden');
        document.getElementById('signupStep1Form').classList.remove('hidden');
        document.getElementById('stepIndicatorText').textContent = 'Tahap 1 dari 2';
        document.getElementById('stepProgressBar').classList.replace('w-full', 'w-1/2');
      });

      // Live Validasi Kekuatan & Kecocokan Password
      const pwdInput = document.getElementById('signupPasswordInput');
      const confirmInput = document.getElementById('signupConfirmInput');

      pwdInput.addEventListener('input', () => {
        const val = pwdInput.value;
        const ruleLen = document.getElementById('pwdRuleLen');
        const ruleNum = document.getElementById('pwdRuleNum');

        ruleLen.classList.toggle('text-hijau-1', val.length >= 8);
        ruleLen.classList.toggle('font-semibold', val.length >= 8);

        const hasNumber = /\d/.test(val);
        ruleNum.classList.toggle('text-hijau-1', hasNumber);
        ruleNum.classList.toggle('font-semibold', hasNumber);

        checkPasswordMatch();
      });

      confirmInput.addEventListener('input', checkPasswordMatch);

      function checkPasswordMatch() {
        const statusEl = document.getElementById('confirmMatchStatus');
        if (!confirmInput.value) {
          statusEl.classList.add('hidden');
          return;
        }
        statusEl.classList.remove('hidden');
        if (pwdInput.value === confirmInput.value) {
          statusEl.textContent = '✓ Kata sandi cocok';
          statusEl.className = 'mt-1 text-[11px] font-semibold text-hijau-1';
        } else {
          statusEl.textContent = '✕ Kata sandi belum cocok';
          statusEl.className = 'mt-1 text-[11px] font-semibold text-merah-2';
        }
      }

      // Toggle Lihat / Sembunyikan Password
      document.querySelectorAll('[data-toggle-pwd]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const target = document.getElementById(btn.getAttribute('data-toggle-pwd'));
          target.type = target.type === 'password' ? 'text' : 'password';
        });
      });

      // Submit Tahap 2 (Selesai Daftar)
      document.getElementById('signupStep2Form').addEventListener('submit', (e) => {
        e.preventDefault();
        const nameVal = document.getElementById('fullNameInput').value.trim();
        const emailVal = document.getElementById('signupEmailInput').value.trim();
        const pwdVal = pwdInput.value;
        const confirmVal = confirmInput.value;

        const nameErr = document.getElementById('nameError');
        const emailErr = document.getElementById('emailError');
        const pwdErr = document.getElementById('passwordError');

        nameErr.classList.add('hidden');
        emailErr.classList.add('hidden');
        pwdErr.classList.add('hidden');

        let valid = true;
        if (nameVal.length < 2) {
          nameErr.textContent = 'Masukkan nama tampilan minimal 2 karakter.';
          nameErr.classList.remove('hidden');
          valid = false;
        }
        if (!emailVal || !emailVal.includes('@')) {
          emailErr.textContent = 'Masukkan alamat email yang valid.';
          emailErr.classList.remove('hidden');
          valid = false;
        }
        if (pwdVal.length < 8 || !/\d/.test(pwdVal)) {
          pwdErr.textContent = 'Kata sandi minimal 8 karakter dan mengandung angka.';
          pwdErr.classList.remove('hidden');
          valid = false;
        }
        if (pwdVal !== confirmVal) {
          checkPasswordMatch();
          valid = false;
        }

        if (!valid) return;

        document.getElementById('successMemberName').textContent = nameVal;
        document.getElementById('successMemberEmail').textContent = emailVal;

        document.getElementById('signupStep2Form').classList.add('hidden');
        document.getElementById('switchToLoginBox').classList.add('hidden');
        document.getElementById('signupSuccessPanel').classList.remove('hidden');
      });

      // Reset Simulasi Form
      document.getElementById('resetDemoBtn').addEventListener('click', () => {
        document.getElementById('signupSuccessPanel').classList.add('hidden');
        document.getElementById('signupStep1Form').classList.remove('hidden');
        document.getElementById('switchToLoginBox').classList.remove('hidden');
        document.getElementById('stepIndicatorText').textContent = 'Tahap 1 dari 2';
        document.getElementById('stepProgressBar').classList.replace('w-full', 'w-1/2');
      });

      // Switch antara Halaman Sign Up & Log In
      document.getElementById('goToLoginBtn').addEventListener('click', () => {
        document.getElementById('signupContainer').classList.add('hidden');
        document.getElementById('loginContainer').classList.remove('hidden');
      });

      document.getElementById('goToSignupBtn').addEventListener('click', () => {
        document.getElementById('loginContainer').classList.add('hidden');
        document.getElementById('signupContainer').classList.remove('hidden');
      });

      // Submit Form Log In (Simulasi tanpa alert)
      document.getElementById('loginForm').addEventListener('submit', (e) => {
        e.preventDefault();
        const email = document.getElementById('loginEmailInput').value.trim();
        const msg = document.getElementById('loginFeedbackMsg');
        if (!email) return;
        msg.textContent = `✓ Berhasil masuk sebagai ${email}. Mengarahkan ke beranda Serumpunologi...`;
        msg.classList.remove('hidden');
      });
    });