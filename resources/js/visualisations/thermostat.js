const formatter = new Intl.NumberFormat('nl-NL', { minimumFractionDigits: 1, maximumFractionDigits: 1 });

export function roomTemperatures(outside) {
    let room = 20;
    let passive = 20;
    let heating = false;
    let activeSteps = 0;
    const regulated = [room];
    const unheated = [passive];

    for (let step = 1; step <= 40; step++) {
        if (room <= 19) heating = true;
        if (room >= 21) heating = false;
        if (heating) activeSteps++;
        room += (outside - room) * 0.05 + (heating ? 1.4 : 0);
        passive += (outside - passive) * 0.05;
        regulated.push(room);
        unheated.push(passive);
    }
    return { regulated, unheated, activeSteps };
}

export function thermostat() {
    return {
        outside: 10,
        get series() { return roomTemperatures(this.outside); },
        line(values) {
            return values.map((value, i) => (42 + i * 7.5) + ',' + (210 - value * 7.5)).join(' ');
        },
        finalValue(values) { return formatter.format(values.at(-1)) + ' °C'; },
    };
}
