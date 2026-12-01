document.addEventListener('DOMContentLoaded', function () {
    const statusField = document.getElementById('fcmanager_match_status');
    if (!statusField) return;

    const scoreFields = [
        'fcmanager_match_goals_for',
        'fcmanager_match_goals_against',
        'fcmanager_match_goals_for_final',
        'fcmanager_match_goals_against_final'
    ].map(id => document.getElementById(id));

    const updateScoreFields = function () {
        const selectedOption = statusField.options[statusField.selectedIndex];
        const enabled = selectedOption.dataset.allowsScores === 'true';
        scoreFields.forEach(field => {
            field.disabled = !enabled;
        });
    };

    statusField.addEventListener('change', updateScoreFields);
    updateScoreFields();
});
