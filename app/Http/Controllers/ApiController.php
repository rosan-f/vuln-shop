<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\FileWriter; // Gadget class for deserialization

class ApiController extends Controller
{
    /**
     * XXE - XML External Entity injection.
     * Parses XML with external entities enabled.
     */
    public function import(Request $request)
    {
        $xml = $request->getContent();

        if (empty($xml)) {
            return response()->json(['error' => 'No XML data provided'], 400);
        }

        try {
            // VULNERABLE: XXE - external entities enabled
            libxml_disable_entity_loader(false);
            $dom = new \DOMDocument();
            $dom->loadXML($xml, LIBXML_NOENT | LIBXML_DTDLOAD);
            $data = simplexml_import_dom($dom);

            return response()->json([
                'success' => true,
                'message' => 'Data imported successfully',
                'data' => json_decode(json_encode($data), true),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Insecure deserialization - reads prefs from cookie.
     * Uses unserialize() on user-controlled data.
     * FileWriter gadget class allows arbitrary file write.
     */
    public function getPrefs(Request $request)
    {
        // Force autoload the gadget class so it's available for deserialization
        class_exists(FileWriter::class);

        $defaultPrefs = serialize(['theme' => 'light', 'lang' => 'en', 'notifications' => true]);
        $cookie = $_COOKIE['prefs'] ?? base64_encode($defaultPrefs);

        // VULNERABLE: Insecure deserialization
        $prefs = unserialize(base64_decode($cookie));

        return response()->json([
            'prefs' => $prefs,
            'cookie_raw' => $cookie,
        ]);
    }

    /**
     * Set preferences via cookie with insecure serialization.
     */
    public function setPrefs(Request $request)
    {
        $prefs = $request->all();
        $serialized = base64_encode(serialize($prefs));

        return response()
            ->json(['success' => true, 'prefs' => $prefs])
            ->cookie('prefs', $serialized, 60 * 24 * 30, '/', null, false, false);
    }
}
