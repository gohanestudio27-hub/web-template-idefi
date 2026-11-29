const hours_card = document.getElementById("hours_card");
const current_time = document.getElementById("current_time");

const time_colors = [
    { hour: 0, color: [23, 37, 70] },
    { hour: 4, color: [23, 37, 70] },
    { hour: 6, color: [130, 117, 150] },
    { hour: 8, color: [248, 204, 148] },
    { hour: 10, color: [254, 237, 178] },
    { hour: 14, color: [254, 243, 199] },
    { hour: 17, color: [250, 211, 141] },
    { hour: 19, color: [211, 139, 107] },
    { hour: 21, color: [38, 54, 93] },
    { hour: 24, color: [23, 37, 70] }
];

function update_hours_card() {

    const time = new Date().toLocaleTimeString("es-CL", {
        timeZone: "America/Santiago",
        hour: "2-digit",
        minute: "2-digit",
        hourCycle: "h23"
    });

    current_time.textContent = time;

    const [hours, minutes] = time.split(":").map(Number);

    const current_hour = hours + minutes / 60;

    for (let i = 0; i < time_colors.length - 1; i++) {

        const start = time_colors[i];
        const end = time_colors[i + 1];

        if (current_hour >= start.hour && current_hour < end.hour) {

            const progress = (current_hour - start.hour) /
                             (end.hour - start.hour);

            const color = start.color.map((value, index) => {
                return Math.round(
                    value + (end.color[index] - value) * progress
                );
            });

            hours_card.style.backgroundColor = `rgb(${color.join(",")})`;

            const linear_color = color.map(value => {
                const channel = value / 255;

                return channel <= 0.04045
                    ? channel / 12.92
                    : Math.pow((channel + 0.055) / 1.055, 2.4);
            });

            const luminance = linear_color[0] * 0.2126 +
                              linear_color[1] * 0.7152 +
                              linear_color[2] * 0.0722;

            hours_card.style.color = luminance > 0.179
                ? "#000000"
                : "#ffffff";

            break;
        }
    }
}

update_hours_card();

setInterval(update_hours_card, 1000);