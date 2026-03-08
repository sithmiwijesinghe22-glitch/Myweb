document.getElementById('superForm').addEventListener('submit', function(e) {
    const salary = parseFloat(document.getElementById('salary').value);
    const bonus = parseFloat(document.getElementById('bonus').value);
    const dependents = parseInt(document.getElementById('dependents').value);
    let errorMsg = '';

    if (salary < 0) errorMsg += 'Salary cannot be negative. ';
    if (bonus < 0) errorMsg += 'Bonus cannot be negative. ';
    if (dependents < 0) errorMsg += 'Dependents cannot be negative. ';

    if (errorMsg) {
        e.preventDefault();
        document.getElementById('error').textContent = errorMsg;
    }
});