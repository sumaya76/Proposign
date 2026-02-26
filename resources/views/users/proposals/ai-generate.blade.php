
<div class="modal fade" id="aiGenerateModal" tabindex="-1" role="dialog" aria-labelledby="addModalExample" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalExample">Ai generate content</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <form id="save-temp-form" class="row" method="POST" action="{{ route('users.proposal.ai.generate') }}">
                @csrf
            <div class="modal-body m-3">

                    <input type="hidden" id="proposalId" name="proposal_id" value="{{ $proposal->id }}" />

                    <div id="section-wrapper">
                        @php
                        $sections = [
                            "Introduction",
                            "Appointment",
                            "Scope of Work",
                            "Timeline",
                            "Responsibilities",
                            "Compensation",
                            "Confidentiality",
                            "Intellectual Property Rights",
                            "Performance Metrics and Reporting",
                            "Dispute Resolution",
                            "Termination",
                            "Training and Handover",
                            "Amendments",
                            "Marketing Rights"
                        ];

                        $section_descriptions = [
                            "Introduction" => "Define the parties involved, the purpose of the agreement, and the collaboration objectives.",
                            "Appointment" => "Specify that one party appoints the other on a non-exclusive basis to provide certain services.",
                            "Scope of Work" => "Describe the services provided, including key deliverables and responsibilities.",
                            "Timeline" => "Specify the contract duration, initial deliverables, and review schedules.",
                            "Responsibilities" => "Detail the roles of both parties in project execution, approvals, and communication.",
                            "Compensation" => "Outline payment structures, commission rates, and any associated costs.",
                            "Confidentiality" => "Include clauses to protect sensitive business information exchanged between both parties.",
                            "Intellectual Property Rights" => "Define ownership of materials, tools, and technology developed under this agreement.",
                            "Performance Metrics and Reporting" => "Specify reporting frequency, KPIs, and performance evaluation processes.",
                            "Dispute Resolution" => "Define the process for handling disputes, including mediation and legal jurisdiction.",
                            "Termination" => "Specify conditions under which the agreement can be terminated and any obligations post-termination.",
                            "Training and Handover" => "Outline the training provided and the post-implementation handover process.",
                            "Amendments" => "Describe how modifications to the contract will be made and documented.",
                            "Marketing Rights" => "Define the rights of either party to use non-sensitive work for marketing purposes."
                        ];
                    @endphp
                        @foreach ($sections as $index => $section)
                            <div class="section-group border rounded p-3 mb-3 position-relative">
                                <button type="button" class="btn-close position-absolute top-0 end-0 m-2" onclick="removeSection(this)" aria-label="Close"></button>
                                <div class="mb-3">
                                    <label>Title <span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" name="title[]" value="{{ $section }}">
                                </div>
                                <div class="mb-3">
                                    <label>Content <span style="color:red;">*</span></label>
                                    <textarea type="text" class="form-control" name="content[]" value="">{{ $section_descriptions[$section] ?? '' }}</textarea>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="col-md-12 mb-3">
                        <button type="button" class="btn btn-secondary" onclick="addSectionAi()">+ Add Section</button>
                    </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <button class="btn btn-success" type="submit">
                    Generate content
                </button>
            </div>
        </form>
        </div>
    </div>
</div>
