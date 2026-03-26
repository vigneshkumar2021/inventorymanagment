<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API: Warehouse Report Explorer</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-color: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --accent-blue: #2563eb;
            --accent-green: #16a34a;
            --accent-gold: #ca8a04;
            --accent-red: #dc2626;
            --border-color: #e2e8f0;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            line-height: 1.6;
            padding: 2rem;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        header {
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 1rem;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        h1 {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--text-main);
        }

        .api-badge {
            background: #eff6ff;
            color: var(--accent-blue);
            padding: 6px 16px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 700;
            border: 1px solid #dbeafe;
        }

        .json-viewer {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 2.5rem;
            font-family: 'Fira Code', monospace;
            font-size: 0.95rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            color: #334155;
        }

        .json-line {
            display: flex;
            margin-bottom: 6px;
        }

        .key { color: var(--accent-blue); margin-right: 8px; font-weight: 500; }
        .string { color: var(--accent-green); }
        .number { color: var(--accent-gold); }
        .bracket { color: #64748b; font-weight: bold; }
        .indent { width: 2.5rem; display: inline-block; }
        .comma { color: #94a3b8; }

        .object-block {
            padding: 0.75rem 0;
            border-left: 2px solid #f1f5f9;
            margin-left: 0.5rem;
            transition: all 0.2s ease;
        }

        .object-block:hover {
            border-left-color: var(--accent-blue);
            background: #fdfdfd;
        }

        .status-bar {
            margin-top: 2rem;
            font-size: 0.8rem;
            color: var(--text-muted);
            display: flex;
            gap: 24px;
            background: white;
            padding: 15px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
        }

        .back-link {
            text-decoration: none;
            color: var(--accent-blue);
            font-size: 0.9rem;
            font-weight: 600;
        }
        .back-link:hover { text-decoration: underline; }
        
        .warn { color: var(--accent-red); font-weight: 900; }
    </style>
</head>
<body>

    <div class="container">
        <header>
            <div>
                <a href="/api/products" class="back-link">← All Products API</a>
            </div>
        </header>

        <div class="json-viewer">
            <div class="json-line"><span class="bracket">{</span></div>
            
            <div class="json-line">
                <span class="indent"></span>
                <span class="key">"warehouse":</span>
                <span class="string">"{{ $warehouse->name }}"</span><span class="comma">,</span>
            </div>

            <div class="json-line">
                <span class="indent"></span>
                <span class="key">"total_items":</span>
                <span class="number">{{ $warehouse->stocks->sum('quantity') }}</span><span class="comma">,</span>
            </div>

            <div class="json-line">
                <span class="indent"></span>
                <span class="key">"products":</span>
                <span class="bracket">[</span>
            </div>

            @foreach($warehouse->stocks as $stock)
                <div class="object-block" style="margin-left: 2.5rem;">
                    <div class="json-line">
                        <span class="indent"></span>
                        <span class="bracket">{</span>
                    </div>
                    
                    <div class="json-line">
                        <span class="indent"></span><span class="indent"></span>
                        <span class="key">"product_name":</span>
                        <span class="string">"{{ $stock->product->name }}"</span><span class="comma">,</span>
                    </div>
                    
                    <div class="json-line">
                        <span class="indent"></span><span class="indent"></span>
                        <span class="key">"quantity":</span>
                        <span class="number">{{ $stock->quantity }}</span><span class="comma">,</span>
                    </div>

                    <div class="json-line">
                        <span class="indent"></span><span class="indent"></span>
                        <span class="key">"expires_at":</span>
                        <span class="string">"{{ $stock->expires_at->format('d--m--Y') }}"</span><span class="comma">,</span>
                    </div>

                    <div class="json-line">
                        <span class="indent"></span><span class="indent"></span>
                        <span class="key">"is_expiring_soon":</span>
                        <span class="number {{ $stock->expires_at->isBetween(now(), now()->addDays(7)) ? 'warn' : '' }}">
                            {{ $stock->expires_at->isBetween(now(), now()->addDays(7)) ? 'true' : 'false' }}
                        </span>
                    </div>

                    <div class="json-line">
                        <span class="indent"></span>
                        <span class="bracket">}</span>{{ !$loop->last ? ',' : '' }}
                    </div>
                </div>
            @endforeach

            <div class="json-line">
                <span class="indent"></span>
                <span class="bracket">]</span>
            </div>

            <div class="json-line"><span class="bracket">}</span></div>
        </div>

        <div class="status-bar">
            <span><strong>Target:</strong> {{ $warehouse->name }}</span>
            <span><strong>Status:</strong> Ready</span>
            <span><strong>View:</strong> Standard Light</span>
        </div>
    </div>

</body>
</html>
