export type VacancyType = 'All' | 'Internship' | 'Studi Independen';

export interface JobVacancy {
    initials: string;
    title: string;
    company: string;
    type: Exclude<VacancyType, 'All'>;
    open: boolean;
    location: string;
    email: string;
    description: string;
    responsibilities: string[];
    requirements: string[];
}

export const VACANCY_FILTERS: VacancyType[] = ['All', 'Internship', 'Studi Independen'];

export const APPLICATION_FORM_URL =
    'https://docs.google.com/forms/d/e/1FAIpQLSdYrZkBFmIvKtDYpFpfJOrDUziBsuzo3TAG5bgoJk-oiGRugQ/viewform';

export const jobVacancies: JobVacancy[] = [
    {
        initials: 'PS',
        title: 'Frontend Developer Intern',
        company: 'PT Sukses Sentosa',
        type: 'Studi Independen',
        open: true,
        location: 'Jakarta Selatan, DKI Jakarta',
        email: 'rekrutmen@suksessentosa.co.id',
        description:
            'Bergabunglah dengan tim engineering PT Sukses Sentosa sebagai Frontend Developer Intern. Kamu akan terlibat langsung dalam pengembangan antarmuka aplikasi web yang digunakan jutaan pengguna, bekerja bersama developer senior, dan belajar best practice industri.',
        responsibilities: [
            'Membangun komponen UI menggunakan React & TypeScript',
            'Berkolaborasi dengan tim desain untuk implementasi Figma ke kode',
            'Melakukan code review dan perbaikan bug',
            'Menulis unit test untuk komponen yang dibuat',
            'Mendokumentasikan komponen di Storybook',
        ],
        requirements: [
            'Mahasiswa aktif S1 Informatika / Ilmu Komputer',
            'Menguasai HTML, CSS, JavaScript dasar',
            'Familiar dengan React atau Vue.js',
            'Mampu membaca desain Figma',
            'Komitmen 3 bulan penuh (WFO/Hybrid)',
        ],
    },
    {
        initials: 'PN',
        title: 'Fullstack Intern',
        company: 'PT Nusantara Solusi',
        type: 'Internship',
        open: true,
        location: 'Yogyakarta, DIY',
        email: 'hr@nusantarasolusi.id',
        description:
            'PT Nusantara Solusi membuka kesempatan magang Fullstack bagi mahasiswa yang ingin mengembangkan kemampuan di sisi frontend dan backend secara bersamaan. Kamu akan mengerjakan fitur nyata pada produk SaaS kami yang aktif digunakan pelanggan korporat.',
        responsibilities: [
            'Mengembangkan fitur baru pada platform SaaS (Laravel + React)',
            'Merancang dan membangun REST API endpoint',
            'Mengintegrasikan layanan pihak ketiga (payment, notifikasi)',
            'Berpartisipasi dalam sprint planning dan daily standup',
            'Memperbaiki bug berdasarkan laporan QA',
        ],
        requirements: [
            'Mahasiswa aktif S1 Informatika semester 5 ke atas',
            'Menguasai salah satu framework backend (Laravel/Express/Django)',
            'Memahami konsep REST API dan database relasional',
            'Familiar dengan Git & GitHub',
            'Mampu bekerja secara mandiri dan dalam tim',
        ],
    },
    {
        initials: 'PS',
        title: 'Data Analyst Intern',
        company: 'PT Sinergi Teknologi',
        type: 'Internship',
        open: true,
        location: 'Bandung, Jawa Barat',
        email: 'internship@sinergiteknologi.com',
        description:
            'Kamu akan bekerja bersama tim Data & Analytics PT Sinergi Teknologi untuk membantu perusahaan mengambil keputusan berbasis data. Posisi ini sangat cocok bagi mahasiswa yang tertarik dengan dunia data science dan business intelligence.',
        responsibilities: [
            'Mengolah dan membersihkan dataset dari berbagai sumber',
            'Membuat visualisasi data menggunakan Tableau / Power BI',
            'Menyusun laporan analitik mingguan untuk manajemen',
            'Mengidentifikasi tren dan pola dari data historis',
            'Mendukung tim dalam eksperimen A/B testing',
        ],
        requirements: [
            'Mahasiswa aktif S1 Informatika / Statistika / Matematika',
            'Menguasai Python atau R untuk analisis data',
            'Familiar dengan SQL dan database',
            'Memahami dasar statistik deskriptif',
            'Nilai IPK minimal 3.00',
        ],
    },
    {
        initials: 'CC',
        title: 'DevOps Intern',
        company: 'CV Citra Bangun',
        type: 'Studi Independen',
        open: false,
        location: 'Surabaya, Jawa Timur',
        email: 'talent@citrabangun.co.id',
        description:
            'Posisi ini saat ini sudah ditutup. CV Citra Bangun membuka program magang DevOps untuk mahasiswa yang ingin memahami infrastruktur cloud, CI/CD pipeline, dan manajemen server secara hands-on di lingkungan produksi nyata.',
        responsibilities: [
            'Mengelola infrastruktur cloud (AWS / GCP)',
            'Membangun dan memelihara pipeline CI/CD (GitHub Actions / Jenkins)',
            'Memonitor performa server dan aplikasi',
            'Mengotomasi proses deployment menggunakan script',
            'Berkolaborasi dengan tim developer untuk optimasi build',
        ],
        requirements: [
            'Mahasiswa aktif S1 Informatika / Teknik Informatika',
            'Familiar dengan Linux command line',
            'Mengenal konsep containerisasi (Docker)',
            'Memahami dasar jaringan komputer',
            'Nilai IPK minimal 3.20',
        ],
    },
    {
        initials: 'PB',
        title: 'QA Intern',
        company: 'PT Berkah Abadi',
        type: 'Internship',
        open: true,
        location: 'Semarang, Jawa Tengah',
        email: 'hrd@berkahahabadi.id',
        description:
            'PT Berkah Abadi mencari mahasiswa yang teliti dan berorientasi kualitas untuk bergabung sebagai QA Intern. Kamu akan memastikan produk digital yang kami rilis bebas dari bug dan memenuhi standar kualitas yang ditetapkan.',
        responsibilities: [
            'Membuat dan menjalankan test case manual',
            'Melaporkan bug secara detail di Jira / Trello',
            'Melakukan regression testing setiap sprint',
            'Berkolaborasi dengan developer untuk reproduksi bug',
            'Mempelajari dasar automation testing (Selenium / Cypress)',
        ],
        requirements: [
            'Mahasiswa aktif S1 Informatika / Sistem Informasi',
            'Teliti dan memiliki perhatian tinggi terhadap detail',
            'Familiar dengan tools manajemen proyek (Jira/Trello)',
            'Memahami siklus pengembangan software (SDLC)',
            'Komunikatif dan mampu bekerja dalam tim',
        ],
    },
    {
        initials: 'PG',
        title: 'Product Management Intern',
        company: 'PT Global Inovasi',
        type: 'Internship',
        open: false,
        location: 'Jakarta Pusat, DKI Jakarta',
        email: 'careers@globalinovasi.id',
        description:
            'Posisi ini saat ini sudah ditutup. PT Global Inovasi membuka program PM Intern untuk mahasiswa yang ingin memahami siklus penuh pengembangan produk digital, mulai dari ideasi, riset pengguna, hingga peluncuran fitur.',
        responsibilities: [
            'Membantu Product Manager menyusun PRD (Product Requirements Document)',
            'Melakukan riset pengguna dan kompetitor',
            'Menganalisis metrik produk (DAU, retention, conversion)',
            'Berkoordinasi dengan tim engineering dan desain',
            'Mempresentasikan temuan kepada stakeholder',
        ],
        requirements: [
            'Mahasiswa aktif S1 Informatika / Manajemen / Bisnis',
            'Berpikir analitis dan suka memecahkan masalah',
            'Familiar dengan tools seperti Notion, Figma, atau Miro',
            'Memiliki kemampuan komunikasi yang baik',
            'Nilai IPK minimal 3.30',
        ],
    },
];
