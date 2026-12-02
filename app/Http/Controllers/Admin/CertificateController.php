<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CertificateRequest;
use App\Models\Certificate;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function __construct(private ImageService $images) {}

    public function index(): View
    {
        return view('admin.certificates.index', ['certificates' => Certificate::ordered()->get()]);
    }

    public function create(): View
    {
        return view('admin.certificates.form', ['certificate' => new Certificate(['is_published' => true])]);
    }

    public function store(CertificateRequest $request): RedirectResponse
    {
        $this->save($request, new Certificate);

        return redirect()->route('admin.certificates.index')->with('success', 'Sertifikat berhasil ditambahkan.');
    }

    public function edit(Certificate $certificate): View
    {
        return view('admin.certificates.form', ['certificate' => $certificate]);
    }

    public function update(CertificateRequest $request, Certificate $certificate): RedirectResponse
    {
        $this->save($request, $certificate);

        return redirect()->route('admin.certificates.index')->with('success', 'Sertifikat berhasil diperbarui.');
    }

    public function destroy(Certificate $certificate): RedirectResponse
    {
        $this->images->delete($certificate->image);
        $certificate->delete();

        return back()->with('success', 'Sertifikat berhasil dihapus.');
    }

    private function save(CertificateRequest $request, Certificate $certificate): void
    {
        $data = $request->safe()->except('image');
        if (empty($data['year']) && ! empty($data['issued_at'])) {
            $data['year'] = (int) substr($data['issued_at'], 0, 4);
        }
        // Certificates keep a higher resolution so text stays readable in the preview.
        $data['image'] = $request->hasFile('image')
            ? $this->images->replace($certificate->image, $request->file('image'), 'certificates', 2200)
            : $certificate->image;

        $certificate->fill($data)->save();
    }
}
