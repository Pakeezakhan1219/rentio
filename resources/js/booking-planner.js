export function calendarDays(year, month) {
    const first = new Date(Date.UTC(year, month, 1));
    const start = 1 - first.getUTCDay();
    return Array.from({ length: 42 }, (_, index) => {
        const day = new Date(Date.UTC(year, month, start + index));
        return {
            iso: day.toISOString().slice(0, 10),
            number: day.getUTCDate(),
            inMonth: day.getUTCMonth() === month,
            label: day.toLocaleDateString('en-PK', {
                timeZone: 'UTC', year: 'numeric', month: 'long', day: 'numeric',
            }),
        };
    });
}

export function rangeOverlaps(ranges, start, end) {
    return ranges.some(range => range.start < end && range.end > start);
}

export default function bookingPlanner(config) {
    const current = config.today.split('-').map(Number);
    return {
        year: current[0],
        month: current[1] - 1,
        checkIn: config.checkIn || '',
        checkOut: config.checkOut || '',
        quote: null,
        error: '',
        loading: false,
        request: null,
        get monthLabel() {
            return new Date(Date.UTC(this.year, this.month, 1))
                .toLocaleDateString('en-PK', { month: 'long', year: 'numeric', timeZone: 'UTC' });
        },
        get days() { return calendarDays(this.year, this.month); },
        get earliestCheckout() {
            if (!this.checkIn) return config.today;
            const date = new Date(this.checkIn + 'T00:00:00Z');
            if (!Number.isFinite(date.getTime())) return config.today;
            date.setUTCDate(date.getUTCDate() + 1);
            return date.toISOString().slice(0, 10);
        },
        get canSubmit() {
            return !this.loading && (!this.checkIn || !this.checkOut || Boolean(this.quote?.available));
        },
        init() {
            if (this.checkIn && this.checkOut) this.loadQuote();
        },
        isBooked(date) {
            return config.ranges.some(range => range.start <= date && range.end > date);
        },
        isPast(date) { return date < config.today; },
        selected(date) {
            return date === this.checkIn || date === this.checkOut ||
                (this.checkIn && this.checkOut && date > this.checkIn && date < this.checkOut);
        },
        shiftMonth(amount) {
            const date = new Date(Date.UTC(this.year, this.month + amount, 1));
            this.year = date.getUTCFullYear();
            this.month = date.getUTCMonth();
        },
        choose(date) {
            if (this.isPast(date)) return;
            if (!this.checkIn || this.checkOut || date <= this.checkIn) {
                if (this.isBooked(date)) return;
                this.checkIn = date;
                this.checkOut = '';
            } else {
                this.checkOut = date;
            }
            this.loadQuote();
        },
        money(amount) {
            return new Intl.NumberFormat('en-PK', { style: 'currency', currency: 'PKR', maximumFractionDigits: 2 }).format(amount);
        },
        async loadQuote() {
            this.request?.abort();
            this.quote = null;
            this.error = '';
            this.loading = false;
            if (!this.checkIn || !this.checkOut) return;
            if (this.checkIn < config.today || this.checkOut <= this.checkIn) {
                this.error = 'Choose a future check-in and a later check-out.';
                return;
            }
            if (rangeOverlaps(config.ranges, this.checkIn, this.checkOut)) {
                this.error = 'These dates include an approved booking. Choose another date range.';
                return;
            }

            const request = new AbortController();
            this.request = request;
            this.loading = true;
            try {
                const params = new URLSearchParams({ check_in: this.checkIn, check_out: this.checkOut });
                const response = await fetch(config.url + '?' + params, {
                    headers: { Accept: 'application/json' }, signal: request.signal, cache: 'no-store',
                });
                const result = await response.json();
                if (!response.ok) {
                    throw new Error(result.errors ? Object.values(result.errors).flat()[0] : 'Unable to calculate this stay.');
                }
                if (this.request !== request) return;
                this.quote = result;
                if (!result.available) this.error = 'These dates have just been booked. Choose another date range.';
            } catch (error) {
                if (error.name !== 'AbortError' && this.request === request) {
                    this.error = error.message || 'Unable to load the price. Please try again.';
                }
            } finally {
                if (this.request === request) this.loading = false;
            }
        },
    };
}
