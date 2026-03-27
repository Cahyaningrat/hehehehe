@extends('layouts.app')
@section('title', 'Contact')

@section('content')

    <div class="pg-header">
        <div>
            <h1 class="pg-title">Help &amp; Support</h1>
            <p class="pg-subtitle">Documentation, FAQ, and support</p>
        </div>
    </div>

    <div class="pg-body">
        <div style="background:var(--card-bg); border:1px solid var(--border); border-radius:var(--r); overflow:hidden;">

            <x-help.tabs active="contact" />

            <div style="padding:24px 28px;">
                <form method="POST" action="{{ route('help.contact.send') }}">
                    @csrf

                    <div style="border:1px solid var(--border); border-radius:10px; padding:24px; display:flex; flex-direction:column; gap:16px;">

                        {{-- Name + Email --}}
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                            <div>
                                <label style="display:block; font-size:13px; font-weight:500; color:var(--text-1); margin-bottom:6px;">Full Name</label>
                                <input type="text" name="name"
                                       value="{{ old('name', auth()->user()->name) }}"
                                       placeholder="Your Name"
                                       style="width:100%; padding:9px 13px; border:1px solid var(--border); border-radius:8px;
                                              font-family:'DM Sans',sans-serif; font-size:13px; color:var(--text-1);
                                              background:#F9FAFB; outline:none; transition:border-color .15s;">
                                @error('name') <p style="margin-top:4px;font-size:11.5px;color:#EF4444;">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label style="display:block; font-size:13px; font-weight:500; color:var(--text-1); margin-bottom:6px;">Email</label>
                                <input type="email" name="email"
                                       value="{{ old('email', auth()->user()->email) }}"
                                       placeholder="your@email.com"
                                       style="width:100%; padding:9px 13px; border:1px solid var(--border); border-radius:8px;
                                              font-family:'DM Sans',sans-serif; font-size:13px; color:var(--text-1);
                                              background:#F9FAFB; outline:none; transition:border-color .15s;">
                                @error('email') <p style="margin-top:4px;font-size:11.5px;color:#EF4444;">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Subject --}}
                        <div>
                            <label style="display:block; font-size:13px; font-weight:500; color:var(--text-1); margin-bottom:6px;">Subject</label>
                            <input type="text" name="subject"
                                   value="{{ old('subject') }}"
                                   placeholder="How can we help?"
                                   style="width:100%; padding:9px 13px; border:1px solid var(--border); border-radius:8px;
                                          font-family:'DM Sans',sans-serif; font-size:13px; color:var(--text-1);
                                          background:#F9FAFB; outline:none; transition:border-color .15s;">
                            @error('subject') <p style="margin-top:4px;font-size:11.5px;color:#EF4444;">{{ $message }}</p> @enderror
                        </div>

                        {{-- Message --}}
                        <div>
                            <label style="display:block; font-size:13px; font-weight:500; color:var(--text-1); margin-bottom:6px;">Message</label>
                            <textarea name="message" rows="5"
                                      placeholder="Describe your issue..."
                                      style="width:100%; padding:9px 13px; border:1px solid var(--border); border-radius:8px;
                                             font-family:'DM Sans',sans-serif; font-size:13px; color:var(--text-1);
                                             background:#F9FAFB; outline:none; resize:vertical; transition:border-color .15s;">{{ old('message') }}</textarea>
                            @error('message') <p style="margin-top:4px;font-size:11.5px;color:#EF4444;">{{ $message }}</p> @enderror
                        </div>

                        @if(session('contact_success'))
                            <div style="display:flex; align-items:center; gap:8px; font-size:13px;
                                        color:#065F46; background:#D1FAE5; border:1px solid #6EE7B7; padding:10px 14px; border-radius:8px;">
                                <svg style="width:15px;height:15px;flex-shrink:0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ session('contact_success') }}
                            </div>
                        @endif

                        <div>
                            <button type="submit"
                                    style="display:inline-flex; align-items:center; gap:6px; padding:9px 18px;
                                           background:var(--accent); color:#fff; border:none; border-radius:8px;
                                           font-family:'DM Sans',sans-serif; font-size:13.5px; font-weight:500;
                                           cursor:pointer; transition:background .15s;">
                                <svg style="width:14px;height:14px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 5v14M5 12h14"/>
                                </svg>
                                Send Message
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection