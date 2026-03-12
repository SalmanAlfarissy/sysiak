function rgbToHex(rgb) {
    // Extract RGB values using regular expressions
    const rgbValues = rgb.match(/\d+/g);

    if (rgbValues.length === 3) {
        var [r, g, b] = rgbValues.map(Number);
    }
    // Ensure the values are within the valid range (0-255)
    r = Math.max(0, Math.min(255, r));
    g = Math.max(0, Math.min(255, g));
    b = Math.max(0, Math.min(255, b));

    // Convert each component to its hexadecimal representation
    const rHex = r.toString(16).padStart(2, '0');
    const gHex = g.toString(16).padStart(2, '0');
    const bHex = b.toString(16).padStart(2, '0');

    // Combine the hexadecimal values with the "#" prefix
    const hexColor = `#${rHex}${gHex}${bHex}`;

    return hexColor.toUpperCase(); // Convert to uppercase for consistency
}

// common function to get charts colors from class
function getChartColorsArray(chartId) {
    const chartElement = document.getElementById(chartId);
    if (chartElement) {
        const colors = chartElement.dataset.chartColors;
        if (colors) {
            const parsedColors = JSON.parse(colors);
            const mappedColors = parsedColors.map((value) => {
                const newValue = value.replace(/\s/g, "");
                if (!newValue.includes("#")) {
                    const element = document.querySelector(newValue);
                    if (element) {
                        const styles = window.getComputedStyle(element);
                        const backgroundColor = styles.backgroundColor;
                        return backgroundColor || newValue;
                    } else {
                        const divElement = document.createElement('div');
                        divElement.className = newValue;
                        document.body.appendChild(divElement);

                        const styles = window.getComputedStyle(divElement);
                        const backgroundColor = styles.backgroundColor.includes("#") ? styles.backgroundColor : rgbToHex(styles.backgroundColor);
                        return backgroundColor || newValue;
                    }
                } else {
                    return newValue;
                }
            });
            return mappedColors;
        } else {
            console.warn(`chart-colors attribute not found on: ${chartId}`);
        }
    }
}

//Pages Interaction
var options = {
    series: [{
        name: 'Pengunjung',
        data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
    },
        // {
        //     name: 'Followers',
        //     data: [10, 18, 13, 23, 33, 39, 30, 21, 36, 42, 39, 46]
        // }
    ],
    chart: {
        height: 350,
        type: 'bar',
        toolbar: {
            show: false,
        }
    },
    plotOptions: {
        bar: {
            borderRadius: 10,
            dataLabels: {
                position: 'top', // top, center, bottom
            },
        }
    },
    dataLabels: {
        enabled: true,
        offsetY: -20,
        style: {
            fontSize: '12px',
            colors: ["#304758"]
        }
    },

    xaxis: {
        categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
        position: 'bottom',
        axisBorder: {
            show: false
        },
        axisTicks: {
            show: false
        },
        crosshairs: {
            fill: {
                type: 'gradient',
                gradient: {
                    colorFrom: '#D8E3F0',
                    colorTo: '#BED1E6',
                    stops: [0, 100],
                    opacityFrom: 0.4,
                    opacityTo: 0.5,
                }
            }
        },
        tooltip: {
            enabled: true,
        }
    },
    yaxis: {
        axisBorder: {
            show: false
        },
        axisTicks: {
            show: false,
        },
        labels: {
            show: false,
        }
    },
    stroke: {
        show: true,
        width: 4,
        colors: ['transparent']
    },
    grid: {
        show: false,
        padding: {
            top: 0,
            right: 0,
            bottom: 0,
            left: -10
        },
    },
    colors: getChartColorsArray("pagesInteraction")
};

//show and hide password
$(document).ready(function() {
    $('#togglePassword').on('click', function() {
        let passwordInput = $('#password');
        var icon = $('#togglePassword');

        if (passwordInput.attr('type') === 'password') {
            passwordInput.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            passwordInput.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });
});

// Inisialisasi Dropzone
function initializeDropzone(dropzoneSelector, previewContainerSelector, fileUrl = null) {
    var dropzonePreviewNode = document.querySelector("#dropzone-preview-list2");
    dropzonePreviewNode.id = ""; // Set ID kosong agar tidak duplikat

    if (dropzonePreviewNode) {
        var previewTemplate = dropzonePreviewNode.parentNode.innerHTML; // Ambil template HTML
        dropzonePreviewNode.parentNode.removeChild(dropzonePreviewNode); // Hapus template preview yang asli

        // Inisialisasi Dropzone
        var dropzone = new Dropzone(dropzoneSelector, {
            url: 'https://httpbin.org/post', // URL untuk mengirim file, ganti dengan URL backend Anda
            method: "post", // Metode pengiriman
            previewTemplate: previewTemplate, // Gunakan template preview yang sudah disiapkan
            previewsContainer: previewContainerSelector, // Tempat untuk menampilkan preview gambar yang di-upload
            maxFilesize: 5, // Maksimal ukuran file dalam MB
            acceptedFiles: "image/*", // Hanya menerima file gambar
            maxFiles: 1, // Batasi hanya satu file yang dapat di-upload
            dictDefaultMessage: "Drag and drop your files or browse your files", // Pesan default
            dictRemoveFile: "Delete", // Ubah label tombol hapus
            init: function() {
                // Jika ada URL file yang sudah ada, tambahkan file ke dalam Dropzone
                if (fileUrl) {
                    var existingFile = {
                        name: fileUrl.split('/').pop(), // Ambil nama file dari URL
                        size: 12345, // Anda bisa mengubah ini dengan ukuran yang sesuai, jika ada
                        url: fileUrl // URL file yang sudah ada dari Spatie MediaLibrary
                    };

                    // Menambahkan file yang ada ke dalam Dropzone
                    this.emit("addedfile", existingFile);
                    this.emit("thumbnail", existingFile, existingFile.url); // Menampilkan thumbnail
                    this.files.push(existingFile); // Menambahkan file ke array files Dropzone
                }

                // Membatasi hanya satu file yang dapat di-upload
                this.on("addedfile", function(file) {
                    if (this.files.length > 1) {
                        this.removeFile(this.files[0]);
                    }
                });
            }
        });
    }
}

//Show dokument
function showUploadedFile(inputId, containerId) {
    $(inputId).on('change', function () {
        var file = this.files[0];
        var container = $(containerId);

        container.empty();

        if (file) {
            var reader = new FileReader();
            reader.onload = function (e) {
                var fileURL = e.target.result;

                if (file.type.startsWith('image/')) {
                    var img = $('<img>', {
                        src: fileURL,
                        style: 'max-width: 100%; height: 100px;',
                    });
                    container.append(img);
                } else if (file.type === 'application/pdf') {
                    var embed = $('<embed>', {
                        src: fileURL,
                        type: 'application/pdf',
                        width: '100%',
                        height: '300px',
                    });
                    container.append(embed);
                } else {
                    alert("Format file tidak didukung. Hanya gambar dan PDF yang diperbolehkan.");
                }
            };
            reader.readAsDataURL(file);
        } else {
            alert("Tidak ada file yang dipilih.");
        }
    });
}

function showFileFromURL(url = null, containerId) {
    var container = $(containerId);
    container.empty();

    if (url) {
        if (url.endsWith('.pdf')) {
            var embed = $('<embed>', {
                src: url,
                type: 'application/pdf',
                width: '100%',
                height: '300px',
            });
            container.append(embed);
        } else {
            var img = $('<img>', {
                src: url,
                style: 'max-width: 100%; height: 100px;',
            });
            container.append(img);
        }
    }
}

//AutoNumeric
function currencyIndonesia(selector) {
    const element = document.querySelector(selector);
    if (!element) {
        console.error(`Selector "${selector}" tidak ditemukan.`);
        return;
    }

    if (AutoNumeric.getAutoNumericElement(selector)) {
        AutoNumeric.getAutoNumericElement(selector).remove();
    }

    new AutoNumeric(selector, {
        digitGroupSeparator: '.',
        decimalCharacter: ',',
        decimalPlaces: 0,
        minimumValue: 0,
        maximumValue: 999999999999,
        currencySymbol: 'Rp. ',
        currencySymbolPlacement: 'p',
        allowNegative: false
    });
}

// AutoNumeric Persentase
function percentage(selector) {
    const element = document.querySelector(selector);
    if (!element) {
        console.error(`Selector "${selector}" tidak ditemukan.`);
        return;
    }

    if (AutoNumeric.getAutoNumericElement(selector)) {
        AutoNumeric.getAutoNumericElement(selector).remove();
    }

    new AutoNumeric(selector, {
        digitGroupSeparator: '.',
        decimalCharacter: ',',
        decimalPlaces: 0,
        minimumValue: '0',
        maximumValue: '100',
        suffixText: ' %',
        allowNegative: false
    });
}

//idr-currency
function idrCurrency(selector) {
    let pembiayaanElement = $(selector);
    let pembiayaanValue = parseFloat(pembiayaanElement.text());
    let formattedPembiayaan = new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
    }).format(pembiayaanValue);
    pembiayaanElement.text(formattedPembiayaan);
}
