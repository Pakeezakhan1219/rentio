import test from 'node:test';
import assert from 'node:assert/strict';
import bookingPlanner, { calendarDays, rangeOverlaps } from '../../resources/js/booking-planner.js';

const config = {
    today: '2027-01-01', url: '/properties/example/quote',
    ranges: [{ start: '2027-01-10', end: '2027-01-15' }],
};

test('calendar is a complete six-week grid across month and year boundaries', () => {
    const days = calendarDays(2027, 0);
    assert.equal(days.length, 42);
    assert.equal(days[0].iso, '2026-12-27');
    assert.equal(days[5].iso, '2027-01-01');
    assert.equal(days[41].iso, '2027-02-06');
    assert.equal(calendarDays(2028, 1).filter(day => day.inMonth).length, 29);
});

test('check-out is exclusive and adjacent reservations are available', () => {
    assert.equal(rangeOverlaps(config.ranges, '2027-01-05', '2027-01-10'), false);
    assert.equal(rangeOverlaps(config.ranges, '2027-01-15', '2027-01-20'), false);
    assert.equal(rangeOverlaps(config.ranges, '2027-01-09', '2027-01-11'), true);
    const planner = bookingPlanner(config);
    assert.equal(planner.isBooked('2027-01-10'), true);
    assert.equal(planner.isBooked('2027-01-15'), false);
});

test('invalid and unavailable ranges prevent submission without making a request', async () => {
    const planner = bookingPlanner(config);
    planner.checkIn = '2027-01-11';
    planner.checkOut = '2027-01-12';
    await planner.loadQuote();
    assert.match(planner.error, /approved booking/);
    assert.equal(planner.canSubmit, false);
    planner.checkOut = '2027-01-10';
    await planner.loadQuote();
    assert.match(planner.error, /later check-out/);
    planner.checkIn = '2026-12-01';
    planner.checkOut = '2027-01-01';
    await planner.loadQuote();
    assert.match(planner.error, /future check-in/);
});

test('date selection resets completed selections and retains server quotes', async () => {
    const savedFetch = globalThis.fetch;
    globalThis.fetch = async () => ({
        ok: true,
        json: async () => ({ available: true, rent: 4000, security_deposit: 1000, rent_and_deposit: 5000 }),
    });
    try {
        const planner = bookingPlanner(config);
        planner.checkIn = '2027-01-20';
        planner.checkOut = '2027-01-22';
        await planner.loadQuote();
        assert.equal(planner.quote.rent_and_deposit, 5000);
        assert.equal(planner.canSubmit, true);
        planner.choose('2027-01-25');
        assert.equal(planner.checkOut, '');
        assert.equal(planner.quote, null);
        assert.equal(planner.earliestCheckout, '2027-01-26');
        planner.shiftMonth(-1);
        assert.equal(planner.year, 2026);
        assert.equal(planner.month, 11);
    } finally {
        globalThis.fetch = savedFetch;
    }
});

test('an older quote response cannot overwrite the most recent date selection', async () => {
    const savedFetch = globalThis.fetch;
    const pending = [];
    globalThis.fetch = () => new Promise(resolve => pending.push(resolve));
    try {
        const planner = bookingPlanner(config);
        planner.checkIn = '2027-01-20';
        planner.checkOut = '2027-01-22';
        const first = planner.loadQuote();
        planner.checkOut = '2027-01-25';
        const second = planner.loadQuote();
        pending[1]({ ok: true, json: async () => ({ available: true, rent: 5000 }) });
        await second;
        pending[0]({ ok: true, json: async () => ({ available: true, rent: 2000 }) });
        await first;
        assert.equal(planner.quote.rent, 5000);
        assert.equal(planner.loading, false);
    } finally {
        globalThis.fetch = savedFetch;
    }
});