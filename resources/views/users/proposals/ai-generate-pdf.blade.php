<div class="modal fade" id="pdfAiGenerateModal" tabindex="-1" role="dialog" aria-labelledby="addModalExample"
    aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalExample">Ai generate content</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <form id="save-temp-form" method="POST" action="{{ route('users.proposal.ai.generate.pdf') }}"
                enctype="multipart/form-data" class="row">
                @csrf

                <div class="modal-body m-3">

                    <input type="hidden" id="proposalId" name="proposal_id" value="{{ $proposal->id }}">

                    <div class="card">
                        <div class="card-header">Input</div>
                        <div class="card-body">

                            <!-- File Type Selection -->
                            <div class="mb-3">
                                <label class="form-label">File Type</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="file_type" id="image-radio"
                                            value="image" checked>
                                        <label class="form-check-label" for="image-radio">Image</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="file_type" id="pdf-radio"
                                            value="pdf">
                                        <label class="form-check-label" for="pdf-radio">PDF</label>
                                    </div>
                                </div>
                            </div>

                            <!-- File Upload -->
                            <div class="mb-3">
                                <label for="file" class="form-label">Upload File (Image or PDF)</label>
                                <input type="file" class="form-control" id="file" name="file"
                                    accept=".jpg,.jpeg,.png,.pdf" required>
                            </div>

                            <!-- PDF Options (Initially Hidden) -->
                            <div class="mb-3 pdf-options d-none">
                                <label class="form-label">PDF Page Selection</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="page_selection"
                                            id="specific-page" value="specific" checked>
                                        <label class="form-check-label" for="specific-page">Specific Page</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="page_selection"
                                            id="all-pages" value="all">
                                        <label class="form-check-label" for="all-pages">All Pages</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Specific Page Number -->
                            <div class="mb-3 page-number-input d-none">
                                <label for="specific_page" class="form-label">Specific Page Number</label>
                                <input type="number" class="form-control" id="specific_page" name="specific_page"
                                    value="1" min="1">
                            </div>

                            <!-- Prompt Template -->
                            <div class="mb-3">
                                <label for="prompt_template" class="form-label">LLaMA Vision Prompt Template</label>
                                <textarea class="form-control" id="prompt_template" name="prompt_template" rows="7">I need to improve the text extracted using OCR from an image. Here's the raw OCR output:

Please analyze the image and correct any OCR errors. Pay special attention to:
1. Fixing misspelled words
2. Correcting misrecognized characters
3. Preserving the original formatting where possible
4. Handling any unclear or ambiguous text based on context
5. If you find any logo, don't process it
6. Only correct words if they are misspelled

Return only the corrected text without any explanations.</textarea>
                            </div>

                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Generate Content</button>
                </div>
            </form>

        </div>
    </div>
</div>
