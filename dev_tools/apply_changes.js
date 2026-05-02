const fs = require('fs');

function extractPhp(file) {
    const data = fs.readFileSync(file, 'utf8');
    const parts = data.split('<!DOCTYPE html>');
    return parts[0];
}

const errorBlock = `
                    <?php if (!empty($error)): ?>
                    <div class="php-alert-message mb-4 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl flex items-start gap-3 transform transition-all duration-300">
                        <span class="material-symbols-outlined text-red-500 mt-0.5">error</span>
                        <div class="flex-1">
                            <h3 class="text-red-800 text-sm font-bold mb-1">Gagal</h3>
                            <p class="text-red-600 text-sm"><?= htmlspecialchars($error) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($success)): ?>
                    <div class="php-alert-message mb-4 p-4 bg-green-50 border-l-4 border-green-500 rounded-r-xl flex items-start gap-3 transform transition-all duration-300">
                        <span class="material-symbols-outlined text-green-500 mt-0.5">check_circle</span>
                        <div class="flex-1">
                            <h3 class="text-green-800 text-sm font-bold mb-1">Berhasil</h3>
                            <p class="text-green-600 text-sm"><?= htmlspecialchars($success) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
`;

function mergeFiles(phpFile, htmlFile, outputFile, formAction) {
    if (!fs.existsSync(phpFile) || !fs.existsSync(htmlFile)) {
        console.log("Missing " + phpFile + " or " + htmlFile);
        return;
    }
    const phpLogic = extractPhp(phpFile);
    let html = fs.readFileSync(htmlFile, 'utf8');
    
    if (formAction) {
        html = html.replace(/<form method="POST"[^>]*>/i, `$&
                        <input type="hidden" name="action" value="${formAction}">`);
    } else {
        html = html.replace(/<form method="POST"[^>]*>/i, `$&`);
    }
    
    html = html.replace(/<form method="POST"/i, errorBlock + '\n                    <form method="POST"');
    
    // In register_teacher and register, the teacher id options are hardcoded in the HTML we fetched!
    // We should replace the <select name="teacher_id"...> </select> with the PHP loop.
    if (outputFile.includes('register.php') && html.includes('teacherSelect')) {
        let selectRegex = /<select name="teacher_id"[^>]*>[\s\S]*?<\/select>/;
        let selectPhp = `<select name="teacher_id" id="teacherSelect" required onchange="showTeacherInfo()"
                            class="input-field w-full px-4 py-3 rounded-xl text-sm appearance-none">
                            <option value="">-- Pilih Wali Kelas --</option>
                            <?php foreach ($teachers as $t): ?>
                            <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['full_name']) ?><?= $t['subject'] ? ' (' . htmlspecialchars($t['subject']) . ')' : '' ?></option>
                            <?php endforeach; ?>
                        </select>`;
        html = html.replace(selectRegex, selectPhp);
    }

    // Replace the javascript teachersData variable with the actual JSON string
    if (outputFile.includes('register.php')) {
        html = html.replace(/const teachersData = \[.*?\];/s, `const teachersData = <?= json_encode($teachers) ?>;`);
    }

    fs.writeFileSync(outputFile, phpLogic + '<!DOCTYPE html>\n' + html.split('<!DOCTYPE html>')[1]);
    console.log("Merged " + outputFile);
}

mergeFiles('frontend/index.php', 'result.html', 'frontend/index.php', 'login');
mergeFiles('frontend/register.php', 'result_register.php', 'frontend/register.php', 'register');
mergeFiles('frontend/login_admin.php', 'result_login_admin.php', 'frontend/login_admin.php', '');
mergeFiles('frontend/login_teacher.php', 'result_login_teacher.php', 'frontend/login_teacher.php', '');
mergeFiles('frontend/register_teacher.php', 'result_register_teacher.php', 'frontend/register_teacher.php', '');

console.log("Done.");
