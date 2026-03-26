<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API: Products Explorer</title>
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
    </style>
</head>
<body>

    <div class="container">
        <header class="flex-column align-items-start gap-4">
            <div class="d-flex w-100 justify-content-between align-items-center">
                <a href="/stocks" class="back-link">← Return to Management Dashboard</a>
            </div>
            
            <div class="d-flex w-100 justify-content-between align-items-end border-top pt-4">
               
                <div class="d-flex gap-2">
                    <a href="/api/warehouse/1/report" class="api-badge text-decoration-none">Warehouse #1 Report</a>
                    <a href="/api/warehouse/2/report" class="api-badge text-decoration-none" style="border-color: #fef08a; color: #a16207; background: #fefce8;">Warehouse #2 Report</a>
                </div>
            </div>
        </header>

        <div class="json-viewer">
            <div class="json-line"><span class="bracket">[</span></div>
            
            @foreach($products as $product)
                <div class="object-block">
                    <div class="json-line">
                        <span class="indent"></span>
                        <span class="bracket">{</span>
                    </div>
                    
                    <div class="json-line">
                        <span class="indent"></span><span class="indent"></span>
                        <span class="key">"id":</span>
                        <span class="number">{{ $product->id }}</span><span class="comma">,</span>
                    </div>
                    
                    <div class="json-line">
                        <span class="indent"></span><span class="indent"></span>
                        <span class="key">"name":</span>
                        <span class="string">"{{ $product->name }}"</span><span class="comma">,</span>
                    </div>

                    <div class="json-line">
                        <span class="indent"></span><span class="indent"></span>
                        <span class="key">"base_price":</span>
                        <span class="number">{{ number_format($product->base_price, 2) }}</span><span class="comma">,</span>
                    </div>

                    <div class="json-line">
                        <span class="indent"></span><span class="indent"></span>
                        <span class="key">"dynamic_price":</span>
                        <span class="number">{{ number_format($product->dynamic_price, 2) }}</span><span class="comma">,</span>
                    </div>

                    <div class="json-line">
                        <span class="indent"></span><span class="indent"></span>
                        <span class="key">"total_stock":</span>
                        <span class="number">{{ $product->total_stock }}</span><span class="comma">,</span>
                    </div>

                    <div class="json-line">
                        <span class="indent"></span><span class="indent"></span>
                        <span class="key">"created_at":</span>
                        <span class="string">"{{ $product->created_at->format('d--m--Y') }}"</span>
                    </div>

                    <div class="json-line">
                        <span class="indent"></span>
                        <span class="bracket">}</span>{{ !$loop->last ? ',' : '' }}
                    </div>
                </div>
            @endforeach

            <div class="json-line"><span class="bracket">]</span></div>
        </div>

        <div class="status-bar">
            <span><strong>Total:</strong> {{ count($products) }} items</span>
            <span><strong>Format:</strong> Prettified JSON</span>
            <span><strong>Env:</strong> API Explorer</span>
        </div>
    </div>

</body>
</html>
