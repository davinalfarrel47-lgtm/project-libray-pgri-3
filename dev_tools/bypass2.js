const https = require('https');
const fs = require('fs');

function fetchPage(url, options = {}) {
    return new Promise((resolve, reject) => {
        const req = https.get(url, options, (res) => {
            let data = '';
            res.on('data', chunk => data += chunk);
            res.on('end', () => resolve({ body: data, headers: res.headers, statusCode: res.statusCode }));
        });
        req.on('error', reject);
    });
}

async function run() {
    const options = {
        headers: {
            'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Accept': 'text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,*/*;q=0.8',
            // Hardcode the cookie we generated successfully last time since it lasts 6 months
            'Cookie': '__test=d82d232126cc0c4d8cf47413b78aa0be'
        }
    };
    
    const pages = ['register.php', 'register_teacher.php', 'login_admin.php', 'login_teacher.php'];
    
    for (let p of pages) {
        console.log("Fetching " + p);
        let res = await fetchPage('https://perpuspgri3.infinityfreeapp.com/' + p, options);
        if (res.body.includes('slowAES.decrypt')) {
             console.log("Got JS challenge again for " + p);
        } else {
             fs.writeFileSync('result_' + p, res.body);
             console.log("Saved " + p + " Length: " + res.body.length);
        }
    }
}

run().catch(console.error);
