<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelpController extends Controller
{
    /* ── Documentation (GET) ── */
    public function documentation()
    {
        return view('help.documentation');
    }

    /* ── FAQ (GET) ── */
    public function faq()
    {
        return view('help.faq');
    }

    /* ── Contact (GET) ── */
    public function contact()
    {
        return view('help.contact');
    }

    /* ── Contact (POST) ── */
    public function sendContact(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        // Kirim email ke support (opsional — uncomment jika Mail sudah dikonfigurasi)
        // Mail::to(config('mail.support_address', 'support@stackup.com'))
        //     ->send(new ContactMail($request->all()));

        return redirect()->route('help.contact')
            ->with('contact_success', 'Pesan berhasil dikirim. Tim kami akan segera menghubungi Anda.');
    }

    /* ── Report Bug (GET) ── */
    public function reportBug()
    {
        return view('help.report-bug');
    }

    /* ── Report Bug (POST) ── */
    public function sendBug(Request $request)
    {
        $request->validate([
            'title'      => 'required|string|max:255',
            'steps'      => 'required|string',
            'expected'   => 'required|string',
            'actual'     => 'required|string',
            'severity'   => 'required|in:low,medium,high,critical',
            'screenshot' => 'nullable|image|max:5120',
        ]);

        // Simpan screenshot jika ada
        $screenshotPath = null;
        if ($request->hasFile('screenshot')) {
            $screenshotPath = $request->file('screenshot')->store('bug-reports', 'public');
        }

        // Kirim notifikasi ke tim (opsional — uncomment jika Mail sudah dikonfigurasi)
        // Mail::to(config('mail.support_address', 'support@stackup.com'))
        //     ->send(new BugReportMail($request->all(), $screenshotPath));

        return redirect()->route('help.report-bug')
            ->with('bug_success', 'Bug report berhasil dikirim. Terima kasih atas laporannya!');
    }
}