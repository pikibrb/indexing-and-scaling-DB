<!DOCTYPE html>
<html>
<head>
    <title>Indexing Benchmark</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body { font-family: Arial, sans-serif; margin:2rem; }
        .btn { padding:0.5rem 1rem; margin:0.5rem; cursor:pointer; }
        #result { margin-top:1rem; font-size:1.2rem; }
    </style>
</head>
<body>
    <h1>Benchmark Indexing</h1>
    <input type="text" id="keyword" placeholder="Keyword search" value="lorem">
    <br>
    <button class="btn" onclick="runBenchmark(true)">Run With Index</button>
    <button class="btn" onclick="runBenchmark(false)">Run Without Index</button>

    <div id="result">Result will appear here...</div>

    <script>
        async function runBenchmark(withIndex) {
            const keyword = document.getElementById('keyword').value;
            const res = await fetch('/run-benchmark', {
                method:'POST',
                headers: {
                    'Content-Type':'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({keyword, with_index: withIndex})
            });
            const data = await res.json();
            document.getElementById('result').innerHTML = `
                <b>${withIndex ? 'With Index' : 'Without Index'}</b><br>
                Time: ${data.time_ms} ms<br>
                Records fetched: ${data.count}
            `;
        }
    </script>
</body>
</html>
