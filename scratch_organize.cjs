const fs = require('fs');
const path = require('path');

const publicDir = path.join(__dirname, 'public');
const viewsDir = path.join(__dirname, 'resources', 'views');

const dirsToCreate = [
    path.join(publicDir, 'assets'),
    path.join(publicDir, 'assets', 'images'),
    path.join(publicDir, 'assets', 'css'),
    path.join(publicDir, 'assets', 'js'),
    path.join(publicDir, 'assets', 'videos')
];

dirsToCreate.forEach(dir => {
    if (!fs.existsSync(dir)) {
        fs.mkdirSync(dir, { recursive: true });
    }
});

const files = fs.readdirSync(publicDir);

const imageExts = ['.jpg', '.jpeg', '.png', '.ico', '.gif'];
const videoExts = ['.mp4', '.webm'];

let imageFiles = [];
let cssFiles = [];
let jsFiles = [];
let videoFiles = [];

files.forEach(file => {
    const fullPath = path.join(publicDir, file);
    if (!fs.statSync(fullPath).isFile()) return;

    const ext = path.extname(file).toLowerCase();
    
    if (imageExts.includes(ext)) {
        imageFiles.push(file);
        fs.renameSync(fullPath, path.join(publicDir, 'assets', 'images', file));
    } else if (ext === '.css') {
        cssFiles.push(file);
        fs.renameSync(fullPath, path.join(publicDir, 'assets', 'css', file));
    } else if (ext === '.js') {
        jsFiles.push(file);
        fs.renameSync(fullPath, path.join(publicDir, 'assets', 'js', file));
    } else if (videoExts.includes(ext)) {
        videoFiles.push(file);
        fs.renameSync(fullPath, path.join(publicDir, 'assets', 'videos', file));
    }
});

// Update references
function updateFile(filePath) {
    if (!fs.existsSync(filePath)) return;
    let content = fs.readFileSync(filePath, 'utf8');
    let original = content;

    const inCssFile = filePath.endsWith('.css');
    
    // Replace images
    imageFiles.forEach(img => {
        const regex = new RegExp(`(?<!assets\/images\/|\\.\\.\/images\/)(['"\\(]?)(${img})(?![-_a-zA-Z0-9])`, 'g');
        const replacementPath = inCssFile ? '../images/' + img : 'assets/images/' + img;
        content = content.replace(regex, `$1${replacementPath}`);
    });

    // Replace videos
    videoFiles.forEach(vid => {
        const regex = new RegExp(`(?<!assets\/videos\/)(['"]?)(${vid})(?![-_a-zA-Z0-9])`, 'g');
        const replacementPath = inCssFile ? '../videos/' + vid : 'assets/videos/' + vid;
        content = content.replace(regex, `$1${replacementPath}`);
    });

    // Replace css
    cssFiles.forEach(css => {
        const regex = new RegExp(`(?<!assets\/css\/)(['"]?)(${css})(?![-_a-zA-Z0-9])`, 'g');
        const replacementPath = inCssFile ? css : 'assets/css/' + css; // self ref usually not an issue
        content = content.replace(regex, `$1${replacementPath}`);
    });

    // Replace js
    jsFiles.forEach(js => {
        const regex = new RegExp(`(?<!assets\/js\/)(['"]?)(${js})(?![-_a-zA-Z0-9])`, 'g');
        const replacementPath = inCssFile ? '../js/' + js : 'assets/js/' + js;
        content = content.replace(regex, `$1${replacementPath}`);
    });

    if (content !== original) {
        fs.writeFileSync(filePath, content, 'utf8');
        console.log('Updated: ' + filePath);
    }
}

function processDirectory(dir) {
    if (!fs.existsSync(dir)) return;
    const items = fs.readdirSync(dir);
    items.forEach(item => {
        const fullPath = path.join(dir, item);
        const stat = fs.statSync(fullPath);
        if (stat.isDirectory()) {
            if (item !== 'assets' && item !== 'vendor') {
                processDirectory(fullPath);
            }
        } else if (['.php', '.html', '.js'].includes(path.extname(fullPath))) {
            updateFile(fullPath);
        }
    });
}

processDirectory(publicDir);
processDirectory(viewsDir);

// Finally, update CSS files inside assets/css
cssFiles.forEach(css => {
    updateFile(path.join(publicDir, 'assets', 'css', css));
});

console.log("Assets moved and references updated.");
