<x-default-layout>
    @section('title')
        IP Lookup
    @endsection
    <style>
        .card-primary.card-outline {
            border-top: 3px solid #007bff;
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">System Security</a></li>
                <li><a href="#" aria-current="page">Login History</a></li>
                <li><a href="#">IP Lookup</a></li>
            </ul>
        </div>
    </div>
    <div class="content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-md-12">

                    <div class="card card-primary mt-5 card-outline">
                        <div class="card-header min-h-30px">
                            <h3 class="card-title"><i class="fas fa-info-circle me-3"></i> IP Details - 46.36.112.131</h3>
                        </div>
                        <div class="card-body py-3">

                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label class="control-label">
                                            <i class="fas fa-flag"></i> Country
                                        </label>
                                        <div class="input-group mar-btm">
                                            <input type="text" class="form-control" value="Türkiye" readonly=""
                                                fdprocessedid="5eyp7g">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label class="control-label">
                                            <i class="fas fa-map-pin"></i> Region
                                        </label>
                                        <input type="text" class="form-control" value="Istanbul" readonly=""
                                            fdprocessedid="wqj2t3">
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label class="control-label">
                                            <i class="fas fa-map"></i> City
                                        </label>
                                        <input type="text" class="form-control" value="Istanbul" readonly=""
                                            fdprocessedid="c3269">
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label class="control-label">
                                            <i class="fas fa-cloud"></i> Internet Service Provider
                                        </label>
                                        <input type="text" class="form-control" value="Turk Telekom" readonly=""
                                            fdprocessedid="xnlj7">
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <label class="control-label">
                                <i class="fas fa-location-arrow"></i> Possible Location
                            </label>
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d37734.2695322937!2d28.948418988333447!3d41.0301954879921!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14cab0f5fd9bb39f%3A0x50b8a2bd49d5a424!2zR2F6aW9zbWFucGHFn2EvxLBzdGFuYnVsLCBUw7xya2l5ZQ!5e0!3m2!1sen!2s!4v1734603618968!5m2!1sen!2s" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>

                    <div class="card card-primary mt-5 card-outline">
                        <div class="card-header min-h-30px">
                            <h3 class="card-title"><i class="fas fa-align-justify me-3"></i> Log Search</h3>
                        </div>
                        <div class="card-body py-3">
                            <div class="table-responsive">
                                <table class="table table-bordered tableStandard">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>No</th>
                                            <th>IP Address</th>
                                            <th>Type</th>
                                            <th>Date</th>
                                            <th>Browser</th>
                                            <th>OS</th>
                                            <th>Country</th>
                                            {{-- <th>Actions</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <tr>
                                            <td>174</td>
                                            <td>78.185.83.212</td>
                                            <td>SQLi</td>
                                            <td>18 December 2024</td>
                                            <td>Google Chrome 128.0.0.0
                                            </td>
                                            <td>Windows 10 x64</td>
                                            <td>Türkiye</td>
                                            {{-- <td>
                                                <a href="log-details.php?id=174"
                                                    class="btn btn-flat btn-primary btn-sm"><i
                                                        class="fas fa-tasks"></i> Details</a>
                                                <a href="all-logs.php?delete-id=174"
                                                    class="btn btn-flat btn-danger btn-sm"><i
                                                        class="fas fa-trash"></i> Delete</a>
                                            </td> --}}
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>

                    <div class="card card-primary mt-5 card-outline">
                        <div class="card-header min-h-30px">
                            <h3 class="card-title"><i class="fas fa-ban me-3"></i> Ban Search</h3>
                        </div>
                        <div class="card-body py-3">
                            <div class="callout callout-info">
                                <strong>No results found for this IP Address</strong>
                            </div>
                        </div>
                    </div>

                    <div class="card card-primary mt-5 card-outline">
                        <div class="card-header min-h-30px">
                            <h3 class="card-title">
                                <i class="fas fa-globe me-3"></i> Proxy Check
                            </h3>
                        </div>
                        <div class="card-body py-3">
                            <div class="table-responsive">
                                <table class="table table-bordered tableStandard">
                                    <thead>
                                        <tr>
                                            <th>Proxy API</th>
                                            <th>Result</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>IPHub</td>
                                            <td class="table-secondary">Empty API Key</td>
                                        </tr>
                                        <tr>
                                            <td>ProxyCheck</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Negative
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>IPHunter</td>
                                            <td class="table-secondary">Empty API Key</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card card-primary mt-5 card-outline">
                        <div class="card-header min-h-30px">
                            <h3 class="card-title"><i class="fas fa-th-list me-3"></i> Blacklist Check</h3>
                        </div>
                        <div class="card-body py-3">
                            <div class="table-responsive">
                                <table class="table table-bordered tableStandard">
                                    <thead>
                                        <tr>
                                            <th>DNSBL</th>
                                            <th>Reverse IP</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>all.s5h.net</td>
                                            <td>212.83.185.78.all.s5h.net</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>b.barracudacentral.org</td>
                                            <td>212.83.185.78.b.barracudacentral.org</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>bl.0spam.org</td>
                                            <td>212.83.185.78.bl.0spam.org</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>bl.spamcop.net</td>
                                            <td>212.83.185.78.bl.spamcop.net</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>blacklist.woody.ch</td>
                                            <td>212.83.185.78.blacklist.woody.ch</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>bogons.cymru.com</td>
                                            <td>212.83.185.78.bogons.cymru.com</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>combined.abuse.ch</td>
                                            <td>212.83.185.78.combined.abuse.ch</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>db.wpbl.info</td>
                                            <td>212.83.185.78.db.wpbl.info</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>dnsbl-1.uceprotect.net</td>
                                            <td>212.83.185.78.dnsbl-1.uceprotect.net</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>dnsbl-2.uceprotect.net</td>
                                            <td>212.83.185.78.dnsbl-2.uceprotect.net</td>
                                            <td class="table-danger"><i class="fas fa-times-circle text-danger"></i> Listed</td>
                                        </tr>
                                        <tr>
                                            <td>dnsbl-3.uceprotect.net</td>
                                            <td>212.83.185.78.dnsbl-3.uceprotect.net</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>dnsbl.dronebl.org</td>
                                            <td>212.83.185.78.dnsbl.dronebl.org</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>drone.abuse.ch</td>
                                            <td>212.83.185.78.drone.abuse.ch</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>duinv.aupads.org</td>
                                            <td>212.83.185.78.duinv.aupads.org</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>dyna.spamrats.com</td>
                                            <td>212.83.185.78.dyna.spamrats.com</td>
                                            <td class="table-danger"><i class="fas fa-times-circle text-danger"></i> Listed</td>
                                        </tr>
                                        <tr>
                                            <td>ips.backscatterer.org</td>
                                            <td>212.83.185.78.ips.backscatterer.org</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>ix.dnsbl.manitu.net</td>
                                            <td>212.83.185.78.ix.dnsbl.manitu.net</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>korea.services.net</td>
                                            <td>212.83.185.78.korea.services.net</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>noptr.spamrats.com</td>
                                            <td>212.83.185.78.noptr.spamrats.com</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>orvedb.aupads.org</td>
                                            <td>212.83.185.78.orvedb.aupads.org</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>proxy.bl.gweep.ca</td>
                                            <td>212.83.185.78.proxy.bl.gweep.ca</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>psbl.surriel.com</td>
                                            <td>212.83.185.78.psbl.surriel.com</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>rbl.0spam.org</td>
                                            <td>212.83.185.78.rbl.0spam.org</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>relays.bl.gweep.ca</td>
                                            <td>212.83.185.78.relays.bl.gweep.ca</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>relays.nether.net</td>
                                            <td>212.83.185.78.relays.nether.net</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>singular.ttk.pte.hu</td>
                                            <td>212.83.185.78.singular.ttk.pte.hu</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>spam.abuse.ch</td>
                                            <td>212.83.185.78.spam.abuse.ch</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>spam.dnsbl.anonmails.de</td>
                                            <td>212.83.185.78.spam.dnsbl.anonmails.de</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>spam.spamrats.com</td>
                                            <td>212.83.185.78.spam.spamrats.com</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>spambot.bls.digibase.ca</td>
                                            <td>212.83.185.78.spambot.bls.digibase.ca</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>spamrbl.imp.ch</td>
                                            <td>212.83.185.78.spamrbl.imp.ch</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>spamsources.fabel.dk</td>
                                            <td>212.83.185.78.spamsources.fabel.dk</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>ubl.lashback.com</td>
                                            <td>212.83.185.78.ubl.lashback.com</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>ubl.unsubscore.com</td>
                                            <td>212.83.185.78.ubl.unsubscore.com</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>virus.rbl.jp</td>
                                            <td>212.83.185.78.virus.rbl.jp</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>wormrbl.imp.ch</td>
                                            <td>212.83.185.78.wormrbl.imp.ch</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>z.mailspike.net</td>
                                            <td>212.83.185.78.z.mailspike.net</td>
                                            <td class="table-success"><i class="fas fa-check-circle text-dark"></i> Not Listed
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>This IP Address is listed in <b>2 blacklists</b> of <b>37 total</b><br>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    @push('scripts')
        <script></script>
    @endpush
</x-default-layout>
