@extends('layouts.app')

@section('page_title', 'Demo Components')

@section('content')
<div x-data="{
    showToast(type, message) {
        window.dispatchEvent(new CustomEvent('notify', { detail: { type, message } }));
    }
}">
    <div style="margin-bottom: 24px;">
        <h1 style="font-size: 22px; font-weight: 800; letter-spacing: -0.03em;">Component Demo</h1>
        <p style="color: var(--muted); font-size: 14px; margin-top: 4px;">Testing refined reusable Blade components.</p>
    </div>

    <!-- Modals Section -->
    <div class="card" style="padding: 22px; margin-bottom: 20px;">
        <div style="font-size: 15px; font-weight: 700; margin-bottom: 16px;">Standard Modals (High z-index)</div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button @click="$dispatch('open-modal-demo')" class="btn btn-primary">Open Standard Modal</button>
            <button @click="$dispatch('open-modal-large')" class="btn btn-secondary">Open Large Modal</button>
        </div>
    </div>
    
            <x-modal id="demo" title="Confirm Action">
                <p style="font-size: 14px; color: var(--muted); line-height: 1.6;">Are you sure you want to perform this action? This operation cannot be easily undone.</p>
                <x-slot name="footer">
                    <button @click="$dispatch('close-modal-demo')" class="btn btn-secondary">Cancel</button>
                    <button @click="showToast('success', 'Action confirmed!'); $dispatch('close-modal-demo')" class="btn btn-primary">Confirm</button>
                </x-slot>
            </x-modal>
    
    <x-modal id="large" title="Detailed Report" size="lg">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div style="padding: 16px; background: #f9fafb; border-radius: 12px; border: 1px solid var(--border);">
                        <div style="font-weight: 700; font-size: 13px; margin-bottom: 6px;">Revenue Growth</div>
                        <div style="font-size: 20px; font-weight: 800; color: #16a34a;">+24.5%</div>
                    </div>
                    <div style="padding: 16px; background: #f9fafb; border-radius: 12px; border: 1px solid var(--border);">
                        <div style="font-weight: 700; font-size: 13px; margin-bottom: 6px;">New Customers</div>
                        <div style="font-size: 20px; font-weight: 800; color: #2563eb;">1,240</div>
                    </div>
                </div>
                <p style="font-size: 14px; color: var(--muted); line-height: 1.6; margin-top: 16px;">
                    The report indicates a strong upward trend in both revenue and customer acquisition metrics for the current quarter.
                </p>
    </x-modal>

    <!-- Modal Alerts Section -->
    <div class="card" style="padding: 22px; margin-bottom: 20px;">
        <div style="font-size: 15px; font-weight: 700; margin-bottom: 16px;">Modal Alerts (Pop-up Style)</div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button @click="$dispatch('open-alert-success')" class="btn btn-success">Success Alert</button>
            <button @click="$dispatch('open-alert-error')" class="btn btn-danger">Error Alert</button>
            <button @click="$dispatch('open-alert-warning')" class="btn btn-warning">Warning Alert</button>
            <button @click="$dispatch('open-alert-confirm')" class="btn btn-primary">Delete Confirmation</button>
        </div>
    </div>

    <!-- Toasts Section -->
    <div class="card" style="padding: 22px; margin-bottom: 20px;">
        <div style="font-size: 15px; font-weight: 700; margin-bottom: 16px;">Toasts (Top-Right)</div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button @click="showToast('info', 'Check out the new features!')" class="btn btn-secondary">Show Info Toast</button>
            <button @click="showToast('success', 'Changes saved successfully!')" class="btn btn-success">Show Success Toast</button>
        </div>
    </div>

    <!-- Toast Containers -->
    <x-toast type="info" />

    <x-toast type="success" />

    <x-toast type="warning" />

    <x-toast type="error" />

    <x-modal-alert id="success" type="success" title="Success!">
        Your project has been successfully deployed to production.
    </x-modal-alert>

        <x-modal-alert id="error" type="error" title="Oops! Something went wrong">
            We encountered an error while processing your request. Please check your internet connection and try again.
        </x-modal-alert>

        <x-modal-alert id="warning" type="warning" title="Incomplete Information">
            Some fields are still empty. Please complete them before proceeding to the next step.
        </x-modal-alert>

        <x-modal-alert id="confirm" type="error" title="Delete User?">
            <p>You are about to delete <strong>John Doe</strong>. This action is permanent and cannot be undone.</p>
            <x-slot name="actions">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; width: 100%;">
                    <button @click="$dispatch('close-alert-confirm')" class="btn btn-secondary" style="justify-content: center;">No, keep it</button>
                    <button @click="showToast('success', 'User deleted successfully.'); $dispatch('close-alert-confirm')" class="btn btn-danger" style="justify-content: center;">Yes, delete</button>
                </div>
            </x-slot>
        </x-modal-alert>
</div>
@endsection
