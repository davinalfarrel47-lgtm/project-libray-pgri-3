const https = require('https');
const http = require('http');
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

function fetchPageHttp(url, options = {}) {
    return new Promise((resolve, reject) => {
        const req = http.get(url, options, (res) => {
            let data = '';
            res.on('data', chunk => data += chunk);
            res.on('end', () => resolve({ body: data, headers: res.headers, statusCode: res.statusCode }));
        });
        req.on('error', reject);
    });
}

async function run() {
    console.log("Fetching initial page...");
    const options = {
        headers: {
            'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Accept': 'text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8'
        }
    };
    let initialUrl = 'https://perpuspgri3.infinityfreeapp.com/';
    let res = await fetchPage(initialUrl, options);
    
    // Look for aes.js or similar logic
    if (res.body.includes('slowAES.decrypt')) {
        console.log("Got JS challenge.");
        // extract the hex strings a, b, c
        const aMatch = res.body.match(/a=toNumbers\("([^"]+)"\)/);
        const bMatch = res.body.match(/b=toNumbers\("([^"]+)"\)/);
        const cMatch = res.body.match(/c=toNumbers\("([^"]+)"\)/);
        
        if (aMatch && bMatch && cMatch) {
            console.log("Found variables a, b, c");
            // we can simulate the aes.js script or try to use a headless browser.
            // Since we don't have slowAES loaded, we could download it.
            let aesScriptUrl = 'http://perpuspgri3.infinityfreeapp.com/aes.js'; // usually http or https
            let aesRes = await fetchPage('https://perpuspgri3.infinityfreeapp.com/aes.js', options).catch(() => null);
            if (!aesRes || aesRes.statusCode !== 200) {
                 aesRes = await fetchPageHttp('http://perpuspgri3.infinityfreeapp.com/aes.js', options);
            }
            fs.writeFileSync('aes.js', aesRes.body);
            
            // Generate the cookie by running it
            const script = `
            const fs = require('fs');
            const code = fs.readFileSync('aes.js', 'utf8');
            eval(code);
            function toNumbers(d){var e=[];d.replace(/(..)/g,function(d){e.push(parseInt(d,16))});return e}
            function toHex(){for(var d=[],d=1==arguments.length&&arguments[0].constructor==Array?arguments[0]:arguments,e="",f=0;f<d.length;f++)e+=(16>d[f]?"0":"")+d[f].toString(16);return e.toLowerCase()}
            var a=toNumbers("${aMatch[1]}"),b=toNumbers("${bMatch[1]}"),c=toNumbers("${cMatch[1]}");
            var cookie = toHex(slowAES.decrypt(c,2,a,b));
            console.log(cookie);
            `;
            fs.writeFileSync('solve.js', script);
            const { execSync } = require('child_process');
            const cookieVal = execSync('node solve.js').toString().trim();
            console.log("Generated cookie __test=" + cookieVal);
            
            options.headers['Cookie'] = '__test=' + cookieVal;
            
            // Refetch the page
            console.log("Refetching main page...");
            let finalRes = await fetchPage('https://perpuspgri3.infinityfreeapp.com/?i=1', options);
            fs.writeFileSync('result.html', finalRes.body);
            console.log("Done! Length: " + finalRes.body.length);
        } else {
             console.log("Could not find a,b,c in body:\n" + res.body);
        }
    } else {
         console.log("No challenge? Saving body.");
         fs.writeFileSync('result.html', res.body);
    }
}

run().catch(console.error);
