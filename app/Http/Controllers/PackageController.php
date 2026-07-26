<?php

namespace App\Http\Controllers;

use App\Http\Requests\PackageUploadRequest;
use App\Models\Account;
use App\Models\PackageRelease;
use App\Services\PackageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PackageController extends Controller
{
    public function __construct(private readonly PackageService $packageService) {}

    /**
     * Display a listing of package releases.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        if (! $user instanceof Account) {
            abort(403, 'Unauthorized access.');
        }

        // Check if user has at least standard privilege to access packages
        if (! $user->isLicensed()) {
            abort(403, 'You need a valid license to access packages.');
        }

        $releases = $this->packageService->getPaginatedReleases(
            $request->filled('channel') ? (string) $request->channel : null,
            15,
            $request->integer('page', 1)
        );

        $stats = $this->packageService->getPackageStatistics();

        return view('packages.index', [
            'releases' => $releases,
            'stats' => $stats,
            'isAdmin' => $user->isAdmin(),
            'canDownload' => $user->isLicensed(),
        ]);
    }

    /**
     * Show the form for uploading a new package.
     */
    public function upload()
    {
        return view('packages.upload');
    }

    /**
     * Store a newly uploaded package.
     */
    public function store(PackageUploadRequest $request)
    {
        $validated = $request->validated();

        $release = $this->packageService->uploadPackage(
            $validated['version'],
            $validated['release_channel'],
            $validated['download_url'],
            $validated['changelog'] ?? null,
            $validated['virus_detection_url'] ?? null
        );

        // Log the event
        event(new \App\Events\PackageUploaded($release));

        return redirect()->route('packages.index')
            ->with('success', 'Package added successfully!');
    }

    /**
     * Display the specified package release.
     */
    public function show(PackageRelease $release)
    {
        $user = Auth::user();
        if (! $user instanceof Account) {
            abort(403, 'Unauthorized access.');
        }

        // Check if user has at least standard privilege to view packages
        if (! $user->isLicensed()) {
            abort(403, 'You need a valid license to view packages.');
        }

        // Check if user has a valid license to download
        $canDownload = $user->isLicensed(); // At least basic privilege

        return view('packages.show', [
            'release' => $release,
            'canDownload' => $canDownload,
            'isAdmin' => $user->isAdmin(),
        ]);
    }

    /**
     * Download a package release.
     */
    public function download(PackageRelease $release)
    {
        $user = Auth::user();
        if (! $user instanceof Account) {
            abort(403, 'Unauthorized access.');
        }

        // Check if user has a valid license to download
        if (! $user->isLicensed()) {
            abort(403, 'You need a valid license to download packages.');
        }

        if (! PackageService::isSafePublicHttpsUrl((string) $release->download_url)) {
            abort(404, 'Package file is unavailable.');
        }

        // Redirect to the actual download URL
        return redirect()->away($release->download_url);
    }

    /**
     * Show package management page with inline actions.
     */
    public function manage()
    {
        $user = Auth::user();
        if (! $user instanceof Account) {
            abort(403, 'Unauthorized access.');
        }

        // Check if user has at least standard privilege to access package management
        if (! $user->isLicensed()) {
            abort(403, 'You need a valid license to access package management.');
        }

        $isAdmin = $user->isAdmin();

        $releases = $this->packageService->getPaginatedReleases(
            request()->filled('channel') ? (string) request()->channel : null,
            20,
            request()->integer('page', 1)
        );

        $stats = $this->packageService->getPackageStatistics();

        return view('packages.manage', [
            'releases' => $releases,
            'stats' => $stats,
            'isAdmin' => $isAdmin,
        ]);
    }

    /**
     * Delete a package release.
     */
    public function destroy(PackageRelease $release)
    {
        $release->delete();

        return redirect()->route('packages.manage')
            ->with('success', 'Package release deleted successfully!');
    }

    /**
     * Bulk delete package releases.
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:package_releases,id',
        ]);

        $deletedCount = PackageRelease::whereIn('id', $request->ids)->delete();

        return redirect()->route('packages.manage')
            ->with('success', "Successfully deleted {$deletedCount} package(s)!");
    }

    /**
     * Update package release changelog.
     */
    public function updateChangelog(Request $request, PackageRelease $release)
    {
        $request->validate([
            'changelog' => 'required|string|max:65535',
        ]);

        $this->packageService->updateChangelog($release, $request->changelog);

        return back()->with('success', 'Changelog updated successfully!');
    }
}
