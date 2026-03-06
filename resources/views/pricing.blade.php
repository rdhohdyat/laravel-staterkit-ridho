@extends('layouts.app')

@section('page_title', 'Pricing')

@section('content')
    <div style="margin-bottom:24px;text-align:center;">
        <h1 style="font-size:22px;font-weight:800;letter-spacing:-0.03em;">Choose Your Plan</h1>
        <p style="color:var(--muted);font-size:14px;margin-top:4px;">Simple, transparent pricing for every team.</p>
    </div>

    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;max-width:900px;margin:0 auto;">
        <div class="pricing-card">
            <div style="font-size:12px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;margin-bottom:10px;">Starter</div>
            <div style="font-size:34px;font-weight:800;color:var(--text);letter-spacing:-0.04em;">Free</div>
            <p style="font-size:13px;color:var(--muted);margin:8px 0 20px;">Perfect for side projects.</p>
            <div style="height:1px;background:var(--border);margin-bottom:18px;"></div>
            <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:24px;">
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg>3 Projects</div>
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg>5GB Storage</div>
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--muted-light);"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#cbd5e1" stroke-width="2.5"><path d="M18 6L6 18M6 6l12 12"/></svg>Analytics</div>
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--muted-light);"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#cbd5e1" stroke-width="2.5"><path d="M18 6L6 18M6 6l12 12"/></svg>Priority Support</div>
            </div>
            <button class="btn btn-secondary" style="width:100%;justify-content:center;">Get Started Free</button>
        </div>
        <div class="pricing-card featured">
            <div style="position:absolute;top:-12px;left:50%;transform:translateX(-50%);background:var(--brand);color:white;font-size:11px;font-weight:700;padding:4px 14px;border-radius:999px;white-space:nowrap;">MOST POPULAR</div>
            <div style="font-size:12px;font-weight:700;color:var(--brand);text-transform:uppercase;letter-spacing:0.06em;margin-bottom:10px;">Pro</div>
            <div style="display:flex;align-items:flex-end;gap:4px;"><span style="font-size:34px;font-weight:800;color:var(--text);letter-spacing:-0.04em;">$29</span><span style="font-size:14px;color:var(--muted);margin-bottom:8px;">/mo</span></div>
            <p style="font-size:13px;color:var(--muted);margin:8px 0 20px;">For growing businesses.</p>
            <div style="height:1px;background:#a7f3d0;margin-bottom:18px;"></div>
            <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:24px;">
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg>Unlimited Projects</div>
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg>50GB Storage</div>
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg>Advanced Analytics</div>
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--muted-light);"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#cbd5e1" stroke-width="2.5"><path d="M18 6L6 18M6 6l12 12"/></svg>Priority Support</div>
            </div>
            <button class="btn btn-primary" style="width:100%;justify-content:center;">Get Started</button>
        </div>
        <div class="pricing-card">
            <div style="font-size:12px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em;margin-bottom:10px;">Enterprise</div>
            <div style="display:flex;align-items:flex-end;gap:4px;"><span style="font-size:34px;font-weight:800;color:var(--text);letter-spacing:-0.04em;">$99</span><span style="font-size:14px;color:var(--muted);margin-bottom:8px;">/mo</span></div>
            <p style="font-size:13px;color:var(--muted);margin:8px 0 20px;">For large organizations.</p>
            <div style="height:1px;background:var(--border);margin-bottom:18px;"></div>
            <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:24px;">
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg>Unlimited Everything</div>
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg>1TB Storage</div>
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg>Custom Analytics</div>
                <div style="display:flex;align-items:center;gap:8px;font-size:13px;"><svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2.5"><path d="M20 7l-8 8-4-4"/></svg>24/7 Priority Support</div>
            </div>
            <button class="btn btn-secondary" style="width:100%;justify-content:center;">Contact Sales</button>
        </div>
    </div>
@endsection
