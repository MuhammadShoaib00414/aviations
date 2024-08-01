<div class="card card-flush">
	<div class="card-body pt-6">
		<ul class="nav nav-pills nav-pills-custom mb-3">
			<li class="nav-item mb-3 me-3 me-lg-6">
				<a class="nav-link btn btn-outline btn-flex btn-color-muted btn-active-color-primary flex-column overflow-hidden w-150px h-85px pt-5 pb-2 active" id="kt_stats_widget_16_tab_link_1" data-bs-toggle="pill" href="#kt_stats_widget_16_tab_1">
					<div class="nav-icon mb-3"><?php echo getIcon('tablet', 'fs-1'); ?></div>
					<span class="nav-text text-gray-800 fw-bold fs-6 lh-1">Flights</span>
					<span class="bullet-custom position-absolute bottom-0 w-100 h-4px bg-primary"></span>
				</a>
			</li>
			<li class="nav-item mb-3 me-3 me-lg-6">
				<a class="nav-link btn btn-outline btn-flex btn-color-muted btn-active-color-primary flex-column overflow-hidden w-150px h-85px pt-5 pb-2" id="kt_stats_widget_16_tab_link_2" data-bs-toggle="pill" href="#kt_stats_widget_16_tab_2">
					<div class="nav-icon mb-3"><?php echo getIcon('tablet', 'fs-1'); ?></div>
					<span class="nav-text text-gray-800 fw-bold fs-6 lh-1">Flight Messages</span>
					<span class="bullet-custom position-absolute bottom-0 w-100 h-4px bg-primary"></span>
				</a>
			</li>
			<li class="nav-item mb-3 me-3 me-lg-6">
				<a class="nav-link btn btn-outline btn-flex btn-color-muted btn-active-color-primary flex-column overflow-hidden w-150px h-85px pt-5 pb-2" id="kt_stats_widget_16_tab_link_3" data-bs-toggle="pill" href="#kt_stats_widget_16_tab_3">
					<div class="nav-icon mb-3"><?php echo getIcon('tablet', 'fs-1'); ?></div>
					<span class="nav-text text-gray-800 fw-bold fs-6 lh-1">Flight Information</span>
					<span class="bullet-custom position-absolute bottom-0 w-100 h-4px bg-primary"></span>
				</a>
			</li>
			<li class="nav-item mb-3 me-3 me-lg-6">
				<a class="nav-link btn btn-outline btn-flex btn-color-muted btn-active-color-primary flex-column overflow-hidden w-150px h-85px pt-5 pb-2" id="kt_stats_widget_16_tab_link_4" data-bs-toggle="pill" href="#kt_stats_widget_16_tab_4">
					<div class="nav-icon mb-3"><?php echo getIcon('tablet', 'fs-1'); ?></div>
					<span class="nav-text text-gray-800 fw-bold fs-6 lh-1">MVT</span>
					<span class="bullet-custom position-absolute bottom-0 w-100 h-4px bg-primary"></span>
				</a>
			</li>
		</ul>
		<div class="tab-content">
			<div class="tab-pane fade show active" id="kt_stats_widget_16_tab_1">
                <form id="kt_project_settings_form" class="form">
                    <div class="card-body p-9">
                        <div class="row mb-8">
                            <div class="col-xl-3">
                                <div class="fs-6 fw-semibold mt-2 mb-3">Flight Name</div>
                            </div>
                            <div class="col-xl-9 fv-row">
                                <input type="text" class="form-control form-control-solid" name="name" value="N/A" />
                            </div>
                        </div>
                        <div class="row mb-8">
                            <div class="col-xl-3">
                                <div class="fs-6 fw-semibold mt-2 mb-3">Flight Type</div>
                            </div>
                            <div class="col-xl-9 fv-row">
                                <input type="text" class="form-control form-control-solid" name="type" value="N/A" />
                            </div>
                        </div>
                        <div class="row mb-8">
                            <div class="col-xl-3">
                                <div class="fs-6 fw-semibold mt-2 mb-3">Flight Description</div>
                            </div>
                            <div class="col-xl-9 fv-row">
                                <textarea name="description" class="form-control form-control-solid h-100px"></textarea>
                            </div>
                        </div>
                        <div class="row mb-8">
                            <div class="col-xl-3">
                                <div class="fs-6 fw-semibold mt-2 mb-3">Date</div>
                            </div>
                            <div class="col-xl-9 fv-row">
                                <div class="position-relative d-flex align-items-center">
                                    <i class="ki-duotone ki-calendar-8 position-absolute ms-4 mb-1 fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span><span class="path6"></span></i>                        <input class="form-control form-control-solid ps-12" name="date" placeholder="Pick a date" id="kt_datepicker_1" />
                                </div>
                            </div>
                        </div>
                        <div class="row mb-8">
                            <div class="col-xl-3">
                                <div class="fs-6 fw-semibold mt-2 mb-3">Notifications</div>
                            </div>
                            <div class="col-xl-9">
                                <div class="d-flex fw-semibold h-100">
                                    <div class="form-check form-check-custom form-check-solid me-9">
                                        <input class="form-check-input" type="checkbox" value="" id="email" />
                                        <label class="form-check-label ms-3" for="email">
                                            Email
                                        </label>
                                    </div>
                                    <div class="form-check form-check-custom form-check-solid">
                                        <input class="form-check-input" type="checkbox" value="" id="phone" checked="checked" />
                                        <label class="form-check-label ms-3" for="phone">
                                            Phone
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-3">
                                <div class="fs-6 fw-semibold mt-2 mb-3">Status</div>
                            </div>
                            <div class="col-xl-9">
                                <div class="form-check form-switch form-check-custom form-check-solid">
                                    <input class="form-check-input" type="checkbox" value="" id="status" name="status" checked="checked" />
                                    <label class="form-check-label  fw-semibold text-gray-400 ms-3" for="status">
                                        Active
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-end py-6 px-9">
                        <button type="submit" class="btn btn-primary" id="kt_project_settings_submit" >Save Changes</button>
                    </div>
                </form>
			</div>
			<div class="tab-pane fade" id="kt_stats_widget_16_tab_2">
				<div class="table-responsive">
					<!--begin::Table-->
					<table class="table table-row-dashed align-middle gs-0 gy-3 my-0">
						<!--begin::Table head-->
						<thead>
							<tr class="fs-7 fw-bold text-gray-400 border-bottom-0">
								<th class="p-0 pb-3 min-w-150px text-start">AUTHOR</th>
								<th class="p-0 pb-3 min-w-100px text-end pe-13">CONV.</th>
								<th class="p-0 pb-3 w-125px text-end pe-7">CHART</th>
								<th class="p-0 pb-3 w-50px text-end">VIEW</th>
							</tr>
						</thead>
						<!--end::Table head-->
						<!--begin::Table body-->
						<tbody>
							<tr>
								<td>
									<div class="d-flex align-items-center">
										<div class="symbol symbol-50px me-3">
											<img src="<?php echo e(image('avatars/300-25.jpg')); ?>" class="" alt="" />
										</div>
										<div class="d-flex justify-content-start flex-column">
											<a href="#" class="text-gray-800 fw-bold text-hover-primary mb-1 fs-6">Brooklyn Simmons</a>
											<span class="text-gray-400 fw-semibold d-block fs-7">Poland</span>
										</div>
									</div>
								</td>
								<td class="text-end pe-13">
									<span class="text-gray-600 fw-bold fs-6">85.23%</span>
								</td>
								<td class="text-end pe-0">
									<div id="kt_table_widget_16_chart_2_1" class="h-50px mt-n8 pe-7" data-kt-chart-color="success"></div>
								</td>
								<td class="text-end">
									<a href="#" class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px"><?php echo getIcon('black-right', 'fs-2 text-gray-500'); ?></a>
								</td>
							</tr>
							<tr>
								<td>
									<div class="d-flex align-items-center">
										<div class="symbol symbol-50px me-3">
											<img src="<?php echo e(image('avatars/300-24.jpg')); ?>" class="" alt="" />
										</div>
										<div class="d-flex justify-content-start flex-column">
											<a href="#" class="text-gray-800 fw-bold text-hover-primary mb-1 fs-6">Esther Howard</a>
											<span class="text-gray-400 fw-semibold d-block fs-7">Mexico</span>
										</div>
									</div>
								</td>
								<td class="text-end pe-13">
									<span class="text-gray-600 fw-bold fs-6">74.83%</span>
								</td>
								<td class="text-end pe-0">
									<div id="kt_table_widget_16_chart_2_2" class="h-50px mt-n8 pe-7" data-kt-chart-color="danger"></div>
								</td>
								<td class="text-end">
									<a href="#" class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px"><?php echo getIcon('black-right', 'fs-2 text-gray-500'); ?></a>
								</td>
							</tr>
							<tr>
								<td>
									<div class="d-flex align-items-center">
										<div class="symbol symbol-50px me-3">
											<img src="<?php echo e(image('avatars/300-20.jpg')); ?>" class="" alt="" />
										</div>
										<div class="d-flex justify-content-start flex-column">
											<a href="#" class="text-gray-800 fw-bold text-hover-primary mb-1 fs-6">Annette Black</a>
											<span class="text-gray-400 fw-semibold d-block fs-7">Haiti</span>
										</div>
									</div>
								</td>
								<td class="text-end pe-13">
									<span class="text-gray-600 fw-bold fs-6">90.06%</span>
								</td>
								<td class="text-end pe-0">
									<div id="kt_table_widget_16_chart_2_3" class="h-50px mt-n8 pe-7" data-kt-chart-color="success"></div>
								</td>
								<td class="text-end">
									<a href="#" class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px"><?php echo getIcon('black-right', 'fs-2 text-gray-500'); ?></a>
								</td>
							</tr>
							<tr>
								<td>
									<div class="d-flex align-items-center">
										<div class="symbol symbol-50px me-3">
											<img src="<?php echo e(image('avatars/300-17.jpg')); ?>" class="" alt="" />
										</div>
										<div class="d-flex justify-content-start flex-column">
											<a href="#" class="text-gray-800 fw-bold text-hover-primary mb-1 fs-6">Marvin McKinney</a>
											<span class="text-gray-400 fw-semibold d-block fs-7">Monaco</span>
										</div>
									</div>
								</td>
								<td class="text-end pe-13">
									<span class="text-gray-600 fw-bold fs-6">54.08%</span>
								</td>
								<td class="text-end pe-0">
									<div id="kt_table_widget_16_chart_2_4" class="h-50px mt-n8 pe-7" data-kt-chart-color="success"></div>
								</td>
								<td class="text-end">
									<a href="#" class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px"><?php echo getIcon('black-right', 'fs-2 text-gray-500'); ?></a>
								</td>
							</tr>
						</tbody>
						<!--end::Table body-->
					</table>
					<!--end::Table-->
				</div>
				<!--end::Table container-->
			</div>
			<!--end::Tap pane-->
			<!--begin::Tap pane-->
			<div class="tab-pane fade" id="kt_stats_widget_16_tab_3">
				<!--begin::Table container-->
				<div class="table-responsive">
					<!--begin::Table-->
					<table class="table table-row-dashed align-middle gs-0 gy-3 my-0">
						<!--begin::Table head-->
						<thead>
							<tr class="fs-7 fw-bold text-gray-400 border-bottom-0">
								<th class="p-0 pb-3 min-w-150px text-start">AUTHOR</th>
								<th class="p-0 pb-3 min-w-100px text-end pe-13">CONV.</th>
								<th class="p-0 pb-3 w-125px text-end pe-7">CHART</th>
								<th class="p-0 pb-3 w-50px text-end">VIEW</th>
							</tr>
						</thead>
						<!--end::Table head-->
						<!--begin::Table body-->
						<tbody>
							<tr>
								<td>
									<div class="d-flex align-items-center">
										<div class="symbol symbol-50px me-3">
											<img src="<?php echo e(image('avatars/300-11.jpg')); ?>" class="" alt="" />
										</div>
										<div class="d-flex justify-content-start flex-column">
											<a href="#" class="text-gray-800 fw-bold text-hover-primary mb-1 fs-6">Jacob Jones</a>
											<span class="text-gray-400 fw-semibold d-block fs-7">New York</span>
										</div>
									</div>
								</td>
								<td class="text-end pe-13">
									<span class="text-gray-600 fw-bold fs-6">52.34%</span>
								</td>
								<td class="text-end pe-0">
									<div id="kt_table_widget_16_chart_3_1" class="h-50px mt-n8 pe-7" data-kt-chart-color="success"></div>
								</td>
								<td class="text-end">
									<a href="#" class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px"><?php echo getIcon('black-right', 'fs-2 text-gray-500'); ?></a>
								</td>
							</tr>
							<tr>
								<td>
									<div class="d-flex align-items-center">
										<div class="symbol symbol-50px me-3">
											<img src="<?php echo e(image('avatars/300-23.jpg')); ?>" class="" alt="" />
										</div>
										<div class="d-flex justify-content-start flex-column">
											<a href="#" class="text-gray-800 fw-bold text-hover-primary mb-1 fs-6">Ronald Richards</a>
											<span class="text-gray-400 fw-semibold d-block fs-7">Madrid</span>
										</div>
									</div>
								</td>
								<td class="text-end pe-13">
									<span class="text-gray-600 fw-bold fs-6">77.65%</span>
								</td>
								<td class="text-end pe-0">
									<div id="kt_table_widget_16_chart_3_2" class="h-50px mt-n8 pe-7" data-kt-chart-color="danger"></div>
								</td>
								<td class="text-end">
									<a href="#" class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px"><?php echo getIcon('black-right', 'fs-2 text-gray-500'); ?></a>
								</td>
							</tr>
							<tr>
								<td>
									<div class="d-flex align-items-center">
										<div class="symbol symbol-50px me-3">
											<img src="<?php echo e(image('avatars/300-4.jpg')); ?>" class="" alt="" />
										</div>
										<div class="d-flex justify-content-start flex-column">
											<a href="#" class="text-gray-800 fw-bold text-hover-primary mb-1 fs-6">Leslie Alexander</a>
											<span class="text-gray-400 fw-semibold d-block fs-7">Pune</span>
										</div>
									</div>
								</td>
								<td class="text-end pe-13">
									<span class="text-gray-600 fw-bold fs-6">82.47%</span>
								</td>
								<td class="text-end pe-0">
									<div id="kt_table_widget_16_chart_3_3" class="h-50px mt-n8 pe-7" data-kt-chart-color="success"></div>
								</td>
								<td class="text-end">
									<a href="#" class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px"><?php echo getIcon('black-right', 'fs-2 text-gray-500'); ?></a>
								</td>
							</tr>
							<tr>
								<td>
									<div class="d-flex align-items-center">
										<div class="symbol symbol-50px me-3">
											<img src="<?php echo e(image('avatars/300-1.jpg')); ?>" class="" alt="" />
										</div>
										<div class="d-flex justify-content-start flex-column">
											<a href="#" class="text-gray-800 fw-bold text-hover-primary mb-1 fs-6">Courtney Henry</a>
											<span class="text-gray-400 fw-semibold d-block fs-7">Mexico</span>
										</div>
									</div>
								</td>
								<td class="text-end pe-13">
									<span class="text-gray-600 fw-bold fs-6">67.84%</span>
								</td>
								<td class="text-end pe-0">
									<div id="kt_table_widget_16_chart_3_4" class="h-50px mt-n8 pe-7" data-kt-chart-color="success"></div>
								</td>
								<td class="text-end">
									<a href="#" class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px"><?php echo getIcon('black-right', 'fs-2 text-gray-500'); ?></a>
								</td>
							</tr>
						</tbody>
						<!--end::Table body-->
					</table>
					<!--end::Table-->
				</div>
				<!--end::Table container-->
			</div>
			<!--end::Tap pane-->
			<!--begin::Tap pane-->
			<div class="tab-pane fade" id="kt_stats_widget_16_tab_4">
				<!--begin::Table container-->
				<div class="table-responsive">
					<!--begin::Table-->
					<table class="table table-row-dashed align-middle gs-0 gy-3 my-0">
						<!--begin::Table head-->
						<thead>
							<tr class="fs-7 fw-bold text-gray-400 border-bottom-0">
								<th class="p-0 pb-3 min-w-150px text-start">AUTHOR</th>
								<th class="p-0 pb-3 min-w-100px text-end pe-13">CONV.</th>
								<th class="p-0 pb-3 w-125px text-end pe-7">CHART</th>
								<th class="p-0 pb-3 w-50px text-end">VIEW</th>
							</tr>
						</thead>
						<!--end::Table head-->
						<!--begin::Table body-->
						<tbody>
							<tr>
								<td>
									<div class="d-flex align-items-center">
										<div class="symbol symbol-50px me-3">
											<img src="<?php echo e(image('avatars/300-12.jpg')); ?>" class="" alt="" />
										</div>
										<div class="d-flex justify-content-start flex-column">
											<a href="#" class="text-gray-800 fw-bold text-hover-primary mb-1 fs-6">Arlene McCoy</a>
											<span class="text-gray-400 fw-semibold d-block fs-7">London</span>
										</div>
									</div>
								</td>
								<td class="text-end pe-13">
									<span class="text-gray-600 fw-bold fs-6">53.44%</span>
								</td>
								<td class="text-end pe-0">
									<div id="kt_table_widget_16_chart_4_1" class="h-50px mt-n8 pe-7" data-kt-chart-color="success"></div>
								</td>
								<td class="text-end">
									<a href="#" class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px"><?php echo getIcon('black-right', 'fs-2 text-gray-500'); ?></a>
								</td>
							</tr>
							<tr>
								<td>
									<div class="d-flex align-items-center">
										<div class="symbol symbol-50px me-3">
											<img src="<?php echo e(image('avatars/300-21.jpg')); ?>" class="" alt="" />
										</div>
										<div class="d-flex justify-content-start flex-column">
											<a href="#" class="text-gray-800 fw-bold text-hover-primary mb-1 fs-6">Marvin McKinneyr</a>
											<span class="text-gray-400 fw-semibold d-block fs-7">Monaco</span>
										</div>
									</div>
								</td>
								<td class="text-end pe-13">
									<span class="text-gray-600 fw-bold fs-6">74.64%</span>
								</td>
								<td class="text-end pe-0">
									<div id="kt_table_widget_16_chart_4_2" class="h-50px mt-n8 pe-7" data-kt-chart-color="danger"></div>
								</td>
								<td class="text-end">
									<a href="#" class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px"><?php echo getIcon('black-right', 'fs-2 text-gray-500'); ?></a>
								</td>
							</tr>
							<tr>
								<td>
									<div class="d-flex align-items-center">
										<div class="symbol symbol-50px me-3">
											<img src="<?php echo e(image('avatars/300-30.jpg')); ?>" class="" alt="" />
										</div>
										<div class="d-flex justify-content-start flex-column">
											<a href="#" class="text-gray-800 fw-bold text-hover-primary mb-1 fs-6">Jacob Jones</a>
											<span class="text-gray-400 fw-semibold d-block fs-7">PManila</span>
										</div>
									</div>
								</td>
								<td class="text-end pe-13">
									<span class="text-gray-600 fw-bold fs-6">88.56%</span>
								</td>
								<td class="text-end pe-0">
									<div id="kt_table_widget_16_chart_4_3" class="h-50px mt-n8 pe-7" data-kt-chart-color="success"></div>
								</td>
								<td class="text-end">
									<a href="#" class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px"><?php echo getIcon('black-right', 'fs-2 text-gray-500'); ?></a>
								</td>
							</tr>
							<tr>
								<td>
									<div class="d-flex align-items-center">
										<div class="symbol symbol-50px me-3">
											<img src="<?php echo e(image('avatars/300-14.jpg')); ?>" class="" alt="" />
										</div>
										<div class="d-flex justify-content-start flex-column">
											<a href="#" class="text-gray-800 fw-bold text-hover-primary mb-1 fs-6">Esther Howard</a>
											<span class="text-gray-400 fw-semibold d-block fs-7">Iceland</span>
										</div>
									</div>
								</td>
								<td class="text-end pe-13">
									<span class="text-gray-600 fw-bold fs-6">63.16%</span>
								</td>
								<td class="text-end pe-0">
									<div id="kt_table_widget_16_chart_4_4" class="h-50px mt-n8 pe-7" data-kt-chart-color="success"></div>
								</td>
								<td class="text-end">
									<a href="#" class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px"><?php echo getIcon('black-right', 'fs-2 text-gray-500'); ?></a>
								</td>
							</tr>
						</tbody>
						<!--end::Table body-->
					</table>
					<!--end::Table-->
				</div>
				<!--end::Table container-->
			</div>
			<!--end::Tap pane-->
			<!--begin::Tap pane-->
			<div class="tab-pane fade" id="kt_stats_widget_16_tab_5">
				<!--begin::Table container-->
				<div class="table-responsive">
					<!--begin::Table-->
					<table class="table table-row-dashed align-middle gs-0 gy-3 my-0">
						<!--begin::Table head-->
						<thead>
							<tr class="fs-7 fw-bold text-gray-400 border-bottom-0">
								<th class="p-0 pb-3 min-w-150px text-start">AUTHOR</th>
								<th class="p-0 pb-3 min-w-100px text-end pe-13">CONV.</th>
								<th class="p-0 pb-3 w-125px text-end pe-7">CHART</th>
								<th class="p-0 pb-3 w-50px text-end">VIEW</th>
							</tr>
						</thead>
						<!--end::Table head-->
						<!--begin::Table body-->
						<tbody>
							<tr>
								<td>
									<div class="d-flex align-items-center">
										<div class="symbol symbol-50px me-3">
											<img src="<?php echo e(image('avatars/300-6.jpg')); ?>" class="" alt="" />
										</div>
										<div class="d-flex justify-content-start flex-column">
											<a href="#" class="text-gray-800 fw-bold text-hover-primary mb-1 fs-6">Jane Cooper</a>
											<span class="text-gray-400 fw-semibold d-block fs-7">Haiti</span>
										</div>
									</div>
								</td>
								<td class="text-end pe-13">
									<span class="text-gray-600 fw-bold fs-6">68.54%</span>
								</td>
								<td class="text-end pe-0">
									<div id="kt_table_widget_16_chart_5_1" class="h-50px mt-n8 pe-7" data-kt-chart-color="success"></div>
								</td>
								<td class="text-end">
									<a href="#" class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px"><?php echo getIcon('black-right', 'fs-2 text-gray-500'); ?></a>
								</td>
							</tr>
							<tr>
								<td>
									<div class="d-flex align-items-center">
										<div class="symbol symbol-50px me-3">
											<img src="<?php echo e(image('avatars/300-10.jpg')); ?>" class="" alt="" />
										</div>
										<div class="d-flex justify-content-start flex-column">
											<a href="#" class="text-gray-800 fw-bold text-hover-primary mb-1 fs-6">Esther Howard</a>
											<span class="text-gray-400 fw-semibold d-block fs-7">Kiribati</span>
										</div>
									</div>
								</td>
								<td class="text-end pe-13">
									<span class="text-gray-600 fw-bold fs-6">55.83%</span>
								</td>
								<td class="text-end pe-0">
									<div id="kt_table_widget_16_chart_5_2" class="h-50px mt-n8 pe-7" data-kt-chart-color="danger"></div>
								</td>
								<td class="text-end">
									<a href="#" class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px"><?php echo getIcon('black-right', 'fs-2 text-gray-500'); ?></a>
								</td>
							</tr>
							<tr>
								<td>
									<div class="d-flex align-items-center">
										<div class="symbol symbol-50px me-3">
											<img src="<?php echo e(image('avatars/300-9.jpg')); ?>" class="" alt="" />
										</div>
										<div class="d-flex justify-content-start flex-column">
											<a href="#" class="text-gray-800 fw-bold text-hover-primary mb-1 fs-6">Jacob Jones</a>
											<span class="text-gray-400 fw-semibold d-block fs-7">Poland</span>
										</div>
									</div>
								</td>
								<td class="text-end pe-13">
									<span class="text-gray-600 fw-bold fs-6">93.46%</span>
								</td>
								<td class="text-end pe-0">
									<div id="kt_table_widget_16_chart_5_3" class="h-50px mt-n8 pe-7" data-kt-chart-color="success"></div>
								</td>
								<td class="text-end">
									<a href="#" class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px"><?php echo getIcon('black-right', 'fs-2 text-gray-500'); ?></a>
								</td>
							</tr>
							<tr>
								<td>
									<div class="d-flex align-items-center">
										<div class="symbol symbol-50px me-3">
											<img src="<?php echo e(image('avatars/300-3.jpg')); ?>" class="" alt="" />
										</div>
										<div class="d-flex justify-content-start flex-column">
											<a href="#" class="text-gray-800 fw-bold text-hover-primary mb-1 fs-6">Ralph Edwards</a>
											<span class="text-gray-400 fw-semibold d-block fs-7">Mexico</span>
										</div>
									</div>
								</td>
								<td class="text-end pe-13">
									<span class="text-gray-600 fw-bold fs-6">64.48%</span>
								</td>
								<td class="text-end pe-0">
									<div id="kt_table_widget_16_chart_5_4" class="h-50px mt-n8 pe-7" data-kt-chart-color="success"></div>
								</td>
								<td class="text-end">
									<a href="#" class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary w-30px h-30px"><?php echo getIcon('black-right', 'fs-2 text-gray-500'); ?></a>
								</td>
							</tr>
						</tbody>
						<!--end::Table body-->
					</table>
					<!--end::Table-->
				</div>
				<!--end::Table container-->
			</div>
			<!--end::Tap pane-->
			<!--end::Table container-->
		</div>
		<!--end::Tab Content-->
	</div>
	<!--end: Card Body-->
</div>
<!--end::Tables widget 16-->
<?php /**PATH D:\laragon\www\ams_fr\resources\views\partials\widgets\tables\_widget-16.blade.php ENDPATH**/ ?>