const fs = require('fs');
let content = fs.readFileSync('resources/views/login.blade.php', 'utf8');

content = content.replace(/href="index.php"/g, 'href="../../public/index.php"');
content = content.replace(/href="db_login.php"/g, 'href="../../public/db_login.php"');
content = content.replace(/fetch\('auth.php'/g, "fetch('../../public/auth.php'");
content = content.replace(/window.location.href = 'admin_dashboard.php'/g, "window.location.href = '../../public/admin_dashboard.php'");
content = content.replace(/window.location.href = 'user_dashboard.php'/g, "window.location.href = '../../public/user_dashboard.php'");

fs.writeFileSync('resources/views/login.blade.php', content);
console.log('Path diperbarui');
