const menu = document.querySelector('select');
const title = document.querySelector('h1');
const details = document.querySelector('dl');

async function loadCountry() {
    menu.disabled = true;
    details.hidden = true;
    title.textContent = 'Loading…';
    try {
        const response = await fetch('api/country.php?code=' + menu.value);
        if (!response.ok) throw new Error();
        const data = await response.json();
        title.textContent = data.name;
        for (const field of details.querySelectorAll('dd')) {
            field.textContent = data[field.id];
        }
        details.hidden = false;
    } catch {
        title.textContent = 'Data unavailable. Reload to retry.';
    } finally {
        menu.disabled = false;
    }
}
menu.addEventListener('change', loadCountry);
loadCountry();
fetch('api/health.php').then(r => r.json()).then(data => {
    document.getElementById('version').textContent = 'Build ' + data.commit;
}).catch(() => {});
