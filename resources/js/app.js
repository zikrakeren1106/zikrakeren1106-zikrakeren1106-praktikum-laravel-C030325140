import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

/*
 * Hero slider beranda.
 */
window.heroSlider = (slides) => ({
    current: 0,
    slides,

    get slide() {
        return this.slides[this.current];
    },

    next() {
        this.current = (this.current + 1) % this.slides.length;
    },

    prev() {
        this.current = (this.current - 1 + this.slides.length) % this.slides.length;
    },

    go(index) {
        this.current = index;
    },
});

/*
 * Filter kategori dan pencarian pada halaman daftar berita.
 */
window.newsDirectory = (articles, categories) => ({
    articles,
    categories,
    active: 'all',
    query: '',

    get filtered() {
        const keyword = this.query.trim().toLowerCase();

        return this.articles.filter((article) => {
            const matchesCategory = this.active === 'all' || article.category === this.active;
            const matchesSearch =
                keyword === '' ||
                `${article.title} ${article.excerpt}`.toLowerCase().includes(keyword);

            return matchesCategory && matchesSearch;
        });
    },

    get filteredSlugs() {
        return this.filtered.map((article) => article.slug);
    },

    setCategory(category) {
        this.active = category;
    },
});

/*
 * Filter jenjang pada halaman program studi.
 */
window.studyProgramFilter = (programs, degrees) => ({
    programs,
    degrees,
    active: 'all',

    get filtered() {
        return this.programs.filter(
            (program) => this.active === 'all' || program.degree === this.active
        );
    },

    countFor(degree) {
        if (degree === 'all') {
            return this.programs.length;
        }

        return this.programs.filter((program) => program.degree === degree).length;
    },
});

Alpine.start();
