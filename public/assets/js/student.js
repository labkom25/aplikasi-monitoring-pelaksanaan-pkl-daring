(function () {
    if (
        !"mediaDevices" in navigator ||
        !"getUserMedia" in navigator.mediaDevices
    ) {
        alert("Camera API is not available in your browser");
        return;
    }

    var update_memory = pico.instantiate_detection_memory(5);
    var facefinder_classify_region = function (r, c, s, pixels, ldim) {
        return -1.0;
    };
    var cascadeurl =
        "https://raw.githubusercontent.com/nenadmarkus/pico/c2e81f9d23cc11d1a612fd21e4f9de0921a5d0d9/rnt/cascades/facefinder";
    fetch(cascadeurl).then(function (response) {
        response.arrayBuffer().then(function (buffer) {
            var bytes = new Int8Array(buffer);
            facefinder_classify_region = pico.unpack_cascade(bytes);
        });
    });

    // current video stream
    let videoStream;

    let userLatitude;
    let userLongitude;
    let detectFace = 0;
    let detectFacePulang;

    var video = null;
    var canvas = null;
    var photo = null;
    var videoPulang = null;
    var canvasPulang = null;

    // get page elements
    video = document.getElementById("video");
    canvas = document.getElementById("canvas");
    photo = document.getElementById("photo");
    videoPulang = document.getElementById("video-pulang");
    canvasPulang = document.getElementById("canvas-pulang");
    videoSakit = document.getElementById("video-sakit");
    canvasSakit = document.getElementById("canvas-sakit");

    // video constraints
    const constraints = {
        video: {
            width: {
                min: 1280,
                ideal: 1920,
                max: 2560,
            },
            height: {
                min: 720,
                ideal: 1080,
                max: 1440,
            },
        },
    };

    // stop video stream
    function stopVideoStream() {
        if (videoStream) {
            videoStream.getTracks().forEach((track) => {
                track.stop();
            });
        }
    }

    function showPosition(position) {
        userLatitude = position.coords.latitude;
        userLongitude = position.coords.longitude;
    }

    function showError(error) {
        switch (error.code) {
            case error.PERMISSION_DENIED:
                Swal.fire({
                    title: "Error!",
                    text: "Untuk mengakses aplikasi ini harus dibutuhkan akses ke lokasi!",
                    icon: "error",
                    confirmButtonText: "OK",
                }).then((result) => {
                    location.reload();
                });
                break;
            case error.POSITION_UNAVAILABLE:
                Swal.fire({
                    title: "Error!",
                    text: "Posisi tidak ditemukan!",
                    icon: "error",
                    confirmButtonText: "OK",
                }).then((result) => {
                    location.reload();
                });
                break;
            case error.TIMEOUT:
                Swal.fire({
                    title: "Error!",
                    text: "Waktu habis saat mengambil titik lokasi!",
                    icon: "error",
                    confirmButtonText: "OK",
                }).then((result) => {
                    location.reload();
                });
                break;
            case error.UNKNOWN_ERROR:
                Swal.fire({
                    title: "Error!",
                    text: "Error tidak diketahui!",
                    icon: "error",
                    confirmButtonText: "OK",
                }).then((result) => {
                    location.reload();
                });
                break;
        }
    }

    $("#belum-isi-jurnal").click(function (event) {
        Swal.fire({
            title: "Error!",
            text: "Jurnal harian belum ditambahkan, silahkan tambahkan terlebih dahulu!",
            icon: "error",
            confirmButtonText: "OK",
        }).then((result) => {
            window.location.href = CREATE_JURNAL;
        });
    });

    $("#submit-absen-masuk").click(function (event) {
        if (userLatitude == null && userLongitude == null) {
            event.preventDefault();
            Swal.fire({
                title: "Error!",
                text: "Lokasi tidak terdeteksi!",
                icon: "error",
                confirmButtonText: "OK",
            }).then((result) => {
                location.reload();
            });
            return;
        } else if (detectFace > 0) {
            var context = canvas.getContext("2d");
            let description = $("input[name='description']:checked").val();
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.drawImage(video, 0, 0, video.videoWidth, video.videoHeight);

            var data = canvas.toDataURL("image/png");
            photo.setAttribute("src", data);

            $.ajax({
                type: "POST",
                url: CHECK_IN,
                data: {
                    _token: jQuery('meta[name="csrf-token"]').attr("content"),
                    imgBase64: data,
                    latitude: userLatitude,
                    longitude: userLongitude,
                    description: $("input[name='description']:checked").val(),
                },
                beforeSend: function () {
                    $("#submit-absen-masuk").prop("disabled", true);
                },
                complete: function () {
                    $("#submit-absen-masuk").prop("disabled", false);
                    $("#submit-absen-masuk").html("Absen Masuk");
                },
                success: function (response) {
                    Swal.fire({
                        title: "Berhasil!",
                        text: "Berhasil melakukan absensi masuk!",
                        icon: "success",
                        confirmButtonText: "OK",
                    }).then((result) => {
                        location.reload();
                    });
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    console.log(
                        xhr.status +
                            "\n" +
                            xhr.responseText +
                            "\n" +
                            thrownError
                    );

                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON;

                        errorsHtml =
                            '<div class="alert alert-secondary dark alert-dismissible fade show" role="alert"><ul>';

                        $.each(errors.errors, function (key, value) {
                            errorsHtml += "<li>" + value + "</li>";
                        });

                        errorsHtml += `</ul>
                        <button class="btn-close" type="button" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>`;

                        $("#alert").html(errorsHtml);
                    }
                },
            });
        } else {
            var context = canvasSakit.getContext("2d");
            let description = $("input[name='description']:checked").val();
            canvasSakit.width = videoSakit.videoWidth;
            canvasSakit.height = videoSakit.videoHeight;
            context.drawImage(
                videoSakit,
                0,
                0,
                videoSakit.videoWidth,
                videoSakit.videoHeight
            );

            var dataSakit = canvasSakit.toDataURL("image/png");
            photo.setAttribute("src", dataSakit);

            if (description == "PERMISSION") {
                let reason = $("#reason").val();

                $.ajax({
                    type: "POST",
                    url: CHECK_IN,
                    data: {
                        _token: jQuery('meta[name="csrf-token"]').attr(
                            "content"
                        ),
                        latitude: userLatitude,
                        longitude: userLongitude,
                        reason: reason,
                        description: $(
                            "input[name='description']:checked"
                        ).val(),
                    },
                    beforeSend: function () {
                        $("#submit-absen-masuk").prop("disabled", true);
                    },
                    complete: function () {
                        $("#submit-absen-masuk").prop("disabled", false);
                        $("#submit-absen-masuk").html("Absen Masuk");
                    },
                    success: function (response) {
                        Swal.fire({
                            title: "Berhasil!",
                            text: "Berhasil melakukan absensi masuk!",
                            icon: "success",
                            confirmButtonText: "OK",
                        }).then((result) => {
                            location.reload();
                        });
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        console.log(
                            xhr.status +
                                "\n" +
                                xhr.responseText +
                                "\n" +
                                thrownError
                        );

                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON;

                            errorsHtml =
                                '<div class="alert alert-secondary dark alert-dismissible fade show" role="alert"><ul>';

                            $.each(errors.errors, function (key, value) {
                                errorsHtml += "<li>" + value + "</li>";
                            });

                            errorsHtml += `</ul>
                            <button class="btn-close" type="button" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>`;

                            $("#alert").html(errorsHtml);
                        }
                    },
                });
            }

            if (description == "SICK") {
                $.ajax({
                    type: "POST",
                    url: CHECK_IN,
                    data: {
                        _token: jQuery('meta[name="csrf-token"]').attr(
                            "content"
                        ),
                        imgBase64: dataSakit,
                        latitude: userLatitude,
                        longitude: userLongitude,
                        description: $(
                            "input[name='description']:checked"
                        ).val(),
                    },
                    beforeSend: function () {
                        $("#submit-absen-masuk").prop("disabled", true);
                    },
                    complete: function () {
                        $("#submit-absen-masuk").prop("disabled", false);
                        $("#submit-absen-masuk").html("Absen Masuk");
                    },
                    success: function (response) {
                        Swal.fire({
                            title: "Berhasil!",
                            text: "Berhasil melakukan absensi masuk!",
                            icon: "success",
                            confirmButtonText: "OK",
                        }).then((result) => {
                            location.reload();
                        });
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        console.log(
                            xhr.status +
                                "\n" +
                                xhr.responseText +
                                "\n" +
                                thrownError
                        );

                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON;

                            errorsHtml =
                                '<div class="alert alert-secondary dark alert-dismissible fade show" role="alert"><ul>';

                            $.each(errors.errors, function (key, value) {
                                errorsHtml += "<li>" + value + "</li>";
                            });

                            errorsHtml += `</ul>
                            <button class="btn-close" type="button" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>`;

                            $("#alert").html(errorsHtml);
                        }
                    },
                });
            }

            if (description == "HOLIDAY") {
                $.ajax({
                    type: "POST",
                    url: CHECK_IN,
                    data: {
                        _token: jQuery('meta[name="csrf-token"]').attr(
                            "content"
                        ),
                        latitude: userLatitude,
                        longitude: userLongitude,
                        description: $(
                            "input[name='description']:checked"
                        ).val(),
                    },
                    beforeSend: function () {
                        $("#submit-absen-masuk").prop("disabled", true);
                    },
                    complete: function () {
                        $("#submit-absen-masuk").prop("disabled", false);
                        $("#submit-absen-masuk").html("Absen Masuk");
                    },
                    success: function (response) {
                        Swal.fire({
                            title: "Berhasil!",
                            text: "Berhasil melakukan absensi masuk!",
                            icon: "success",
                            confirmButtonText: "OK",
                        }).then((result) => {
                            location.reload();
                        });
                    },
                    error: function (xhr, ajaxOptions, thrownError) {
                        console.log(
                            xhr.status +
                                "\n" +
                                xhr.responseText +
                                "\n" +
                                thrownError
                        );

                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON;

                            errorsHtml =
                                '<div class="alert alert-secondary dark alert-dismissible fade show" role="alert"><ul>';

                            $.each(errors.errors, function (key, value) {
                                errorsHtml += "<li>" + value + "</li>";
                            });

                            errorsHtml += `</ul>
                            <button class="btn-close" type="button" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>`;

                            $("#alert").html(errorsHtml);
                        }
                    },
                });
            }

            if (description == "PRESENT") {
                if (detectFace == 0) {
                    event.preventDefault();
                    Swal.fire({
                        title: "Error!",
                        text: "Wajah tidak terdeteksi!",
                        icon: "error",
                        confirmButtonText: "OK",
                    });
                    return;
                }
            }
        }
    });

    $("#submit-absen-pulang").click(function (event) {
        if (userLatitude == null && userLongitude == null) {
            event.preventDefault();
            Swal.fire({
                title: "Error!",
                text: "Lokasi tidak terdeteksi!",
                icon: "error",
                confirmButtonText: "OK",
            }).then((result) => {
                location.reload();
            });
            return;
        } else if (detectFacePulang > 0) {
            var context = canvasPulang.getContext("2d");
            canvasPulang.width = videoPulang.videoWidth;
            canvasPulang.height = videoPulang.videoHeight;
            context.drawImage(
                videoPulang,
                0,
                0,
                videoPulang.videoWidth,
                videoPulang.videoHeight
            );

            var data = canvasPulang.toDataURL("image/png");
            photo.setAttribute("src", data);

            $.ajax({
                type: "POST",
                url: CHECK_OUT,
                data: {
                    _token: jQuery('meta[name="csrf-token"]').attr("content"),
                    imgBase64: data,
                    latitude: userLatitude,
                    longitude: userLongitude,
                    check_in_id: $("input[name='check_in_id']").val(),
                },
                beforeSend: function () {
                    $("#submit-absen-pulang").prop("disabled", true);
                },
                complete: function () {
                    $("#submit-absen-pulang").prop("disabled", false);
                    $("#submit-absen-pulang").html("Absen Pulang");
                },
                success: function (response) {
                    Swal.fire({
                        title: "Berhasil!",
                        text: "Berhasil melakukan absensi keluar!",
                        icon: "success",
                        confirmButtonText: "OK",
                    }).then((result) => {
                        location.reload();
                    });
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    console.log(
                        xhr.status +
                            "\n" +
                            xhr.responseText +
                            "\n" +
                            thrownError
                    );

                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON;

                        errorsHtml =
                            '<div class="alert alert-secondary dark alert-dismissible fade show" role="alert"><ul>';

                        $.each(errors.errors, function (key, value) {
                            errorsHtml += "<li>" + value + "</li>";
                        });

                        errorsHtml += `</ul>
                        <button class="btn-close" type="button" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>`;

                        $("#alert-checkout").html(errorsHtml);
                    }
                },
            });
        } else {
            event.preventDefault();
            Swal.fire({
                title: "Error!",
                text: "Wajah tidak terdeteksi!",
                icon: "error",
                confirmButtonText: "OK",
            });
            return;
        }
    });

    function tampilAlert() {
        Swal.fire({
            title: "Error!",
            text: "Lokasi tidak terdeteksi!",
            icon: "error",
            confirmButtonText: "OK",
        }).then((result) => {
            location.reload();
        });
    }

    function browserDetect() {
        let userAgent = navigator.userAgent;

        if (
            userAgent.match(
                /UBrowser|firefox|fxios|opr|UCBrowser|VivoBrowser|MiuiBrowser|Vivaldi|Yowser|YaBrowser|SamsungBrowser|DuckDuckGo|HeyTapBrowser|RealmeBrowser/i
            )
        ) {
            alert(
                "Untuk mengakses aplikasi ini harus menggunakan aplikasi google chrome atau update versi dari google chrome!"
            );
            location.reload();
        }
    }

    // initialize
    async function initializeCamera() {
        stopVideoStream();

        const updatedConstraints = {
            ...constraints,
            facingMode: {
                exact: "user",
            },
        };

        await navigator.mediaDevices.getUserMedia(updatedConstraints);

        try {
            var ctx = canvas.getContext("2d");

            function rgba_to_grayscale(rgba, nrows, ncols) {
                var gray = new Uint8Array(nrows * ncols);
                for (var r = 0; r < nrows; ++r)
                    for (var c = 0; c < ncols; ++c)
                        gray[r * ncols + c] =
                            (2 * rgba[r * 4 * ncols + 4 * c + 0] +
                                7 * rgba[r * 4 * ncols + 4 * c + 1] +
                                1 * rgba[r * 4 * ncols + 4 * c + 2]) /
                            10;
                return gray;
            }

            var processfn = function (video, dt) {
                let ctxWidth = 640;
                let ctxHeight = 480;

                var context = canvas.getContext("2d");
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                context.drawImage(video, 0, 0);

                if (canvas.width > 0 && canvas.height > 0) {
                    ctxWidth = canvas.width;
                    ctxHeight = canvas.height;
                }

                var rgba = context.getImageData(0, 0, ctxWidth, ctxHeight).data;

                image = {
                    pixels: rgba_to_grayscale(rgba, ctxHeight, ctxWidth),
                    nrows: ctxHeight,
                    ncols: ctxWidth,
                    ldim: ctxWidth,
                };

                params = {
                    shiftfactor: 0.1,
                    minsize: 100,
                    maxsize: 3000,
                    scalefactor: 1.1,
                };

                dets = pico.run_cascade(
                    image,
                    facefinder_classify_region,
                    params
                );
                dets = update_memory(dets);
                dets = pico.cluster_detections(dets, 0.2);

                detectFace = dets.length;
            };

            var mycamvas = new camvas(ctx, processfn, video);
        } catch (err) {
            Swal.fire({
                title: "Error!",
                text: "Untuk mengakses aplikasi ini harus dibutuhkan akses ke kamera!",
                icon: "error",
                confirmButtonText: "OK",
            }).then((result) => {
                location.reload();
            });
        }
    }

    async function initializeCameraPulang() {
        stopVideoStream();

        const updatedConstraints = {
            ...constraints,
            facingMode: {
                exact: "user",
            },
        };

        await navigator.mediaDevices.getUserMedia(updatedConstraints);

        try {
            var ctx = canvasPulang.getContext("2d");

            function rgba_to_grayscale(rgba, nrows, ncols) {
                var gray = new Uint8Array(nrows * ncols);
                for (var r = 0; r < nrows; ++r)
                    for (var c = 0; c < ncols; ++c)
                        gray[r * ncols + c] =
                            (2 * rgba[r * 4 * ncols + 4 * c + 0] +
                                7 * rgba[r * 4 * ncols + 4 * c + 1] +
                                1 * rgba[r * 4 * ncols + 4 * c + 2]) /
                            10;
                return gray;
            }

            var processfn = function (video, dt) {
                let ctxWidth = 640;
                let ctxHeight = 480;

                var context = canvasPulang.getContext("2d");
                canvasPulang.width = video.videoWidth;
                canvasPulang.height = video.videoHeight;
                context.drawImage(video, 0, 0);

                if (canvasPulang.width > 0 && canvasPulang.height > 0) {
                    ctxWidth = canvasPulang.width;
                    ctxHeight = canvasPulang.height;
                }

                var rgba = context.getImageData(0, 0, ctxWidth, ctxHeight).data;

                image = {
                    pixels: rgba_to_grayscale(rgba, ctxHeight, ctxWidth),
                    nrows: ctxHeight,
                    ncols: ctxWidth,
                    ldim: ctxWidth,
                };

                params = {
                    shiftfactor: 0.1,
                    minsize: 100,
                    maxsize: 3000,
                    scalefactor: 1.1,
                };

                dets = pico.run_cascade(
                    image,
                    facefinder_classify_region,
                    params
                );
                dets = update_memory(dets);
                dets = pico.cluster_detections(dets, 0.2);

                detectFacePulang = dets.length;
            };

            var mycamvas = new camvas(ctx, processfn, videoPulang);
        } catch (err) {
            Swal.fire({
                title: "Error!",
                text: "Untuk mengakses aplikasi ini harus dibutuhkan akses ke kamera!",
                icon: "error",
                confirmButtonText: "OK",
            }).then((result) => {
                location.reload();
            });
        }
    }

    async function initializeCameraSakit() {
        stopVideoStream();

        const updatedConstraints = {
            video: {
                facingMode: {
                    ideal: "environment",
                },
                width: {
                    min: 1280,
                    ideal: 1920,
                    max: 2560,
                },
                height: {
                    min: 720,
                    ideal: 1080,
                    max: 1440,
                },
            },
        };

        try {
            const config = await navigator.mediaDevices.getUserMedia(
                updatedConstraints
            );
            videoSakit.srcObject = config;

            videoSakit.onloadedmetadata = () => {
                canvasSakit.width = videoSakit.videoWidth;
                canvasSakit.height = videoSakit.videoHeight;
                canvasSakit.getContext("2d").drawImage(videoSakit, 0, 0);
            };
        } catch (err) {
            Swal.fire({
                title: "Error!",
                text: "Untuk mengakses aplikasi ini harus dibutuhkan akses ke kamera!",
                icon: "error",
                confirmButtonText: "OK",
            }).then((result) => {
                location.reload();
            });
        }
    }

    async function initializeLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition, showError);
        } else {
            alert("Geolocation is not supported by this browser.");
            return;
        }
    }

    $(document).ready(function () {
        browserDetect();

        $("input[name='description']").change(() => {
            let selectedValue = $('input[name="description"]:checked').val();

            if (selectedValue == "PRESENT") {
                $("#video-sakit").hide();
                $("#video").show();
                $("#form-alasan").hide();
                $("#foto-absen-masuk").show();
                initializeCamera();
                $("#title-foto-absen-masuk").html("Foto:");
            } else if (selectedValue == "PERMISSION") {
                detectFace = 0;
                $("#form-alasan").show();
                $("#foto-absen-masuk").hide();
            } else if (selectedValue == "SICK") {
                $("#video").hide();
                $("#video-sakit").show();
                $("#form-alasan").hide();
                detectFace = 0;
                $("#foto-absen-masuk").show();
                initializeCameraSakit();
                $("#title-foto-absen-masuk").html(
                    "Foto Keterangan Sakit: <br> (Bisa Obat atau Surat Keterang Sakit)"
                );
            } else {
                detectFace = 0;
                $("#form-alasan").hide();
                $("#foto-absen-masuk").hide();
            }
        });

        initializeLocation();

        $("#form-alasan").hide();
        $("#foto-absen-masuk").hide();

        $("#absen-pulang-btn").click(() => {
            initializeCameraPulang();
        });

        $("#submit-absen-masuk").prop("disabled", true);
        $("#submit-absen-pulang").prop("disabled", true);

        setTimeout(function () {
            $("#submit-absen-masuk").prop("disabled", false);
            $("#submit-absen-pulang").prop("disabled", false);
        }, 7000);
    });
})();
