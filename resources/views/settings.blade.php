@extends('layouts.app')

@section('page_title', 'Settings')

@section('content')
    <div style="margin-bottom:24px;">
        <h1 style="font-size:22px;font-weight:800;letter-spacing:-0.03em;">Settings</h1>
        <p style="color:var(--muted);font-size:14px;margin-top:4px;">Manage your account and preferences.</p>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <!-- Profile -->
        <div class="card" style="padding:22px;">
            <div style="font-size:15px;font-weight:700;margin-bottom:4px;">Profile Information</div>
            <p style="font-size:13px;color:var(--muted);margin-bottom:20px;">Update your personal details.</p>
            <div style="display:flex;align-items:center;gap:14px;margin-bottom:20px;">
                <div class="avatar" style="width:60px;height:60px;background:linear-gradient(135deg,#059669,#10b981);color:white;font-size:18px;font-weight:700;">JD</div>
                <div>
                    <button class="btn btn-secondary btn-sm" style="margin-bottom:6px;">Change Photo</button>
                    <p style="font-size:11px;color:var(--muted-light);">JPG, GIF or PNG. Max size 2MB.</p>
                </div>
            </div>
            <div style="display:flex;flex-direction:column;gap:14px;">
                <div>
                    <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Full Name</label>
                    <div class="input-wrap">
                        <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <input type="text" class="form-input has-left" value="John Doe"/>
                    </div>
                </div>
                <div>
                    <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Email</label>
                    <div class="input-wrap">
                        <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <input type="email" class="form-input has-left" value="john@nexadash.io"/>
                    </div>
                </div>
                <div>
                    <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Role</label>
                    <div class="input-wrap">
                        <svg class="i-left" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        <select class="form-input has-left">
                            <option selected>Administrator</option>
                            <option>Editor</option>
                            <option>Viewer</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label style="font-size:12px;font-weight:600;color:var(--muted);display:block;margin-bottom:6px;">Bio</label>
                    <textarea class="form-input" rows="3" style="resize:none;">Building awesome products with NexaDash.</textarea>
                </div>
            </div>
            <div style="margin-top:18px;padding-top:16px;border-top:1px solid var(--border);display:flex;gap:10px;">
                <button class="btn btn-primary">
                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v14a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/></svg>
                    Save Changes
                </button>
                <button class="btn btn-secondary">Cancel</button>
            </div>
        </div>

        <!-- Notifications + Danger Zone -->
        <div style="display:flex;flex-direction:column;gap:16px;">
            <div class="card" style="padding:22px;">
                <div style="font-size:15px;font-weight:700;margin-bottom:4px;">Notifications</div>
                <p style="font-size:13px;color:var(--muted);margin-bottom:18px;">Choose how you receive alerts.</p>
                <div style="display:flex;flex-direction:column;gap:14px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;">
                        <div>
                            <div style="font-size:13px;font-weight:500;">Email Notifications</div>
                            <div style="font-size:12px;color:var(--muted-light);margin-top:1px;">Receive updates via email</div>
                        </div>
                        <label class="toggle"><input type="checkbox" checked/><span class="toggle-slider"></span></label>
                    </div>
                    <div style="height:1px;background:var(--border);"></div>
                    <div style="display:flex;align-items:center;justify-content:space-between;">
                        <div>
                            <div style="font-size:13px;font-weight:500;">Push Notifications</div>
                            <div style="font-size:12px;color:var(--muted-light);margin-top:1px;">Receive push alerts in browser</div>
                        </div>
                        <label class="toggle"><input type="checkbox" checked/><span class="toggle-slider"></span></label>
                    </div>
                    <div style="height:1px;background:var(--border);"></div>
                    <div style="display:flex;align-items:center;justify-content:space-between;">
                        <div>
                            <div style="font-size:13px;font-weight:500;">Marketing Emails</div>
                            <div style="font-size:12px;color:var(--muted-light);margin-top:1px;">Product news and updates</div>
                        </div>
                        <label class="toggle"><input type="checkbox"/><span class="toggle-slider"></span></label>
                    </div>
                    <div style="height:1px;background:var(--border);"></div>
                    <div style="display:flex;align-items:center;justify-content:space-between;">
                        <div>
                            <div style="font-size:13px;font-weight:500;">Security Alerts</div>
                            <div style="font-size:12px;color:var(--muted-light);margin-top:1px;">Login attempts and changes</div>
                        </div>
                        <label class="toggle"><input type="checkbox" checked/><span class="toggle-slider"></span></label>
                    </div>
                </div>
            </div>
            <div class="card" style="padding:22px;border:1px solid #fecaca;">
                <div style="font-size:15px;font-weight:700;color:#dc2626;margin-bottom:4px;">Danger Zone</div>
                <p style="font-size:13px;color:var(--muted);margin-bottom:18px;">Irreversible actions — proceed with caution.</p>
                <div style="display:flex;flex-direction:column;gap:10px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 14px;background:#fff1f2;border-radius:10px;border:1px solid #fecaca;">
                        <div>
                            <div style="font-size:13px;font-weight:600;color:#dc2626;">Delete Account</div>
                            <div style="font-size:12px;color:#f87171;">Permanently remove your account and all data.</div>
                        </div>
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 14px;background:#fffbeb;border-radius:10px;border:1px solid #fde68a;">
                        <div>
                            <div style="font-size:13px;font-weight:600;color:#92400e;">Reset All Settings</div>
                            <div style="font-size:12px;color:#b45309;">Restore all settings to default values.</div>
                        </div>
                        <button class="btn btn-warning btn-sm">Reset</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
