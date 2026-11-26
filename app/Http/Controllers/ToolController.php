<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ToolController extends Controller
{
    public function pingForm()
    {
        return view('tools.ping');
    }

    /**
     * Command injection - shell_exec with unsanitized user input.
     */
    public function ping(Request $request)
    {
        $host = $request->input('host', '');
        $output = '';

        if ($host) {
            // VULNERABLE: Command injection via unsanitized input
            $output = shell_exec("ping -c 1 " . $host . " 2>&1");

            // Fallback for Windows
            if ($output === null) {
                $output = shell_exec("ping -n 1 " . $host . " 2>&1");
            }
        }

        return view('tools.ping', compact('host', 'output'));
    }

    public function fetchForm()
    {
        return view('tools.fetch');
    }

    /**
     * SSRF - file_get_contents with no URL validation.
     * Can access internal services, cloud metadata, etc.
     */
    public function fetch(Request $request)
    {
        $url = $request->input('url', '');
        $content = '';
        $error = '';

        if ($url) {
            try {
                // VULNERABLE: No URL validation, allows SSRF
                $content = file_get_contents($url);
            } catch (\Exception $e) {
                $error = $e->getMessage();
            }

            // Also try with error suppression
            if (empty($content) && empty($error)) {
                $content = @file_get_contents($url);
                if ($content === false) {
                    $error = "Failed to fetch URL: $url";
                }
            }
        }

        return view('tools.fetch', compact('url', 'content', 'error'));
    }

    /**
     * SSRF via webhook - POST to arbitrary URL.
     */
    public function webhook(Request $request)
    {
        $url = $request->input('url');
        $data = $request->input('data', '');

        if (!$url) {
            return response()->json(['error' => 'URL is required'], 400);
        }

        try {
            $ctx = stream_context_create([
                'http' => [
                    'method' => 'POST',
                    'header' => 'Content-Type: application/x-www-form-urlencoded',
                    'content' => $data,
                    'timeout' => 5,
                ]
            ]);
            $result = @file_get_contents($url, false, $ctx);

            return response()->json([
                'success' => true,
                'url' => $url,
                'response' => $result ?: 'No response body',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
