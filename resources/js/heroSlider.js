export default function heroSlider(slides) {
    return {
        currentSlide: 0,
        slides: slides,
        autoplay: null,
        direction: 'next',

        init() {
            this.autoplay = setInterval(() => this.next(), 5000);
        },

        prev() {
            clearInterval(this.autoplay);
            this.direction = 'prev';
            this.currentSlide =
                (this.currentSlide - 1 + this.slides.length) % this.slides.length;

            this.autoplay = setInterval(() => this.next(), 5000);
        },

        next() {
            this.direction = 'next';
            this.currentSlide =
                (this.currentSlide + 1) % this.slides.length;
        }
    };
}