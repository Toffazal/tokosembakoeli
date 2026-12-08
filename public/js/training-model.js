/**
 * Training Model Machine Learning - Dashboard & Real-Time Terminal Manager
 */
$(document).ready(function () {
    const config = window.TrainingConfig || {};
    let pollInterval = null;
    let cooldownInterval = null;
    let featureChartInstance = null;
    let isTrainingRunning = config.isRunning || false;
    let currentCooldown = parseInt(config.cooldownRemaining || 0, 10);

    function renderFeatureImportanceChart(items) {
        if (!Array.isArray(items) || items.length === 0 || typeof Chart === 'undefined') {
            return;
        }
        $('#featureImportanceEmpty').addClass('d-none');
        const dynamicHeight = Math.max(460, items.length * 46 + 90);
        $('#featureImportanceContainer').removeClass('d-none').css('height', `${dynamicHeight}px`);

        const canvas = document.getElementById('featureImportanceChart');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');

        if (featureChartInstance) {
            featureChartInstance.destroy();
        }

        const labels = items.map(it => it.label || it.feature);
        const rfData = items.map(it => Number(it.rf_importance || 0));
        const xgbData = items.map(it => Number(it.xgb_importance || 0));

        featureChartInstance = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Random Forest (%)',
                        data: rfData,
                        backgroundColor: 'rgba(25, 135, 84, 0.78)',
                        borderColor: 'rgba(25, 135, 84, 1)',
                        borderWidth: 1,
                        borderRadius: 4,
                        barPercentage: 0.75,
                        categoryPercentage: 0.72
                    },
                    {
                        label: 'XGBoost (%)',
                        data: xgbData,
                        backgroundColor: 'rgba(255, 193, 7, 0.85)',
                        borderColor: 'rgba(255, 193, 7, 1)',
                        borderWidth: 1,
                        borderRadius: 4,
                        barPercentage: 0.75,
                        categoryPercentage: 0.72
                    }
                ]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                return `${ctx.dataset.label}: ${ctx.parsed.x}%`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        max: 100,
                        title: { display: true, text: 'Tingkat Pengaruh Fitur (%)' }
                    },
                    y: {
                        ticks: {
                            padding: 8,
                            font: { size: 12 }
                        }
                    }
                }
            }
        });
    }

    // Render grafik awal jika data sudah ada
    renderFeatureImportanceChart(config.featureImportance || []);

    // =========================================================================
    // 1. MODAL DETAIL TRAINING HANDLER
    // =========================================================================
    $(document).on('click', '.btn-detail-training', function () {
        const btn = $(this);

        // Informasi Eksekusi
        $('#mKode').text(btn.data('kode') || '-');
        $('#mPemicu').text(btn.data('pemicu') || '-');
        $('#mWaktuMulai').text(btn.data('waktumulai') || '-');
        $('#mWaktuSelesai').text(btn.data('waktuselesai') || '-');
        $('#mDurasi').text(btn.data('durasi') || '-');

        // Status Badge
        const status = btn.data('status') || '';
        const statusBadge = $('#mStatusBadge');
        statusBadge.removeClass('bg-success bg-warning bg-danger bg-secondary text-white text-dark');
        if (status === 'success') {
            statusBadge.addClass('bg-success text-white').text('Sukses');
        } else if (status === 'running') {
            statusBadge.addClass('bg-warning text-dark').text('Berjalan');
        } else if (status === 'failed') {
            statusBadge.addClass('bg-danger text-white').text('Gagal');
        } else {
            statusBadge.addClass('bg-secondary text-white').text(status || '-');
        }

        // Informasi Dataset
        $('#mTotalTransaksi').text(btn.data('transaksi') || '0');
        $('#mTotalProduk').text(btn.data('produk') || '0');
        $('#mTanggalAwal').text(btn.data('tanggalawal') || '-');
        $('#mTanggalAkhir').text(btn.data('tanggalakhir') || '-');
        $('#mModelTerbaik').text(btn.data('modelterbaik') || '-');

        // Evaluasi Metrik MAE & Status Komparasi
        const maeRf = btn.data('maerf');
        const maeXgb = btn.data('maexgb');
        const modelTerbaik = btn.data('modelterbaik') || '';

        $('#mMaeRf').text(maeRf || '-');
        $('#mMaeXgb').text(maeXgb || '-');

        if (modelTerbaik === 'Random Forest') {
            $('#mStatusRf').html('<span class="badge bg-success text-white"><i class="fas fa-award me-1"></i> Terbaik (Terpilih)</span>');
            $('#mStatusXgb').html('<span class="badge bg-light text-muted border">Alternatif</span>');
        } else if (modelTerbaik === 'XGBoost') {
            $('#mStatusRf').html('<span class="badge bg-light text-muted border">Alternatif</span>');
            $('#mStatusXgb').html('<span class="badge bg-success text-white"><i class="fas fa-award me-1"></i> Terbaik (Terpilih)</span>');
        } else {
            $('#mStatusRf').html('<span class="text-muted">-</span>');
            $('#mStatusXgb').html('<span class="text-muted">-</span>');
        }

        // Pesan Error jika gagal
        const error = btn.data('error');
        if (error && String(error).trim() !== '') {
            $('#mErrorText').text(error);
            $('#mErrorSection').removeClass('d-none');
        } else {
            $('#mErrorSection').addClass('d-none');
        }

        // Payload JSON - Metrics
        const metrics = btn.data('metrics');
        if (metrics && (typeof metrics === 'object' ? Object.keys(metrics).length > 0 : String(metrics).trim() !== '')) {
            const jsonMetricsStr = typeof metrics === 'object' ? JSON.stringify(metrics, null, 2) : metrics;
            $('#mMetricsJson').text(jsonMetricsStr);
            $('#mMetricsAccordion').removeClass('d-none');
        } else {
            $('#mMetricsAccordion').addClass('d-none');
        }

        // Payload JSON - Prediksi Snapshot
        const prediksi = btn.data('prediksi');
        if (prediksi && (typeof prediksi === 'object' ? Object.keys(prediksi).length > 0 : String(prediksi).trim() !== '')) {
            const jsonPrediksiStr = typeof prediksi === 'object' ? JSON.stringify(prediksi, null, 2) : prediksi;
            $('#mPrediksiJson').text(jsonPrediksiStr);
            $('#mPrediksiAccordion').removeClass('d-none');
        } else {
            $('#mPrediksiAccordion').addClass('d-none');
        }
    });

    // =========================================================================
    // 2. REAL-TIME TERMINAL LOGGER
    // =========================================================================
    function getTime() {
        const d = new Date();
        const h = String(d.getHours()).padStart(2, '0');
        const m = String(d.getMinutes()).padStart(2, '0');
        const s = String(d.getSeconds()).padStart(2, '0');
        return `${h}:${m}:${s}`;
    }

    function appendLog(msg, type = 'info') {
        const colors = {
            info: '#7aa2f7',
            success: '#9ece6a',
            warning: '#e0af68',
            error: '#f7768e',
            system: '#bb9af7',
            dim: '#7982a9'
        };
        const color = colors[type] || '#c0caf5';
        const line = $('<div>')
            .css({ color: color, 'word-break': 'break-all', 'margin-bottom': '3px' })
            .html(`<span style="color:#565f89;">[${getTime()}]</span> ${msg}`);

        $('#terminalBody').append(line);
        const terminalEl = $('#terminalBody')[0];
        if (terminalEl) {
            terminalEl.scrollTop = terminalEl.scrollHeight;
        }
    }

    $('#btnClearTerminal').on('click', function () {
        $('#terminalBody').html('<div class="text-secondary">[SYSTEM] Log terminal dibersihkan.</div>');
    });

    // =========================================================================
    // 3. COOLDOWN TIMER
    // =========================================================================
    function formatTimer(seconds) {
        const m = Math.floor(seconds / 60);
        const s = seconds % 60;
        return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
    }

    function startCooldown(seconds) {
        if (cooldownInterval) clearInterval(cooldownInterval);
        currentCooldown = seconds;
        if (currentCooldown <= 0) return;

        $('#cooldownAlert').removeClass('d-none');
        $('#cooldownTimer').text(formatTimer(currentCooldown));
        $('#btnRunTraining').prop('disabled', true);
        $('#btnIcon').html('<i class="fas fa-hourglass-half"></i>');
        $('#trainingStatusBadge')
            .removeClass('bg-success bg-warning')
            .addClass('bg-secondary text-white')
            .text('Cooldown');
        $('#btnText').text(`Cooldown (${formatTimer(currentCooldown)})`);

        cooldownInterval = setInterval(function () {
            currentCooldown--;
            if (currentCooldown <= 0) {
                clearInterval(cooldownInterval);
                $('#cooldownAlert').addClass('d-none');
                $('#btnRunTraining').prop('disabled', false);
                $('#btnIcon').html('<i class="fas fa-play"></i>');
                $('#btnText').text('Mulai Training Sekarang');
                $('#trainingStatusBadge')
                    .removeClass('bg-secondary bg-warning')
                    .addClass('bg-success text-white')
                    .text('Siap');
                appendLog('Masa cooldown 10 menit telah berakhir. Tombol training manual kembali aktif.', 'success');
            } else {
                $('#cooldownTimer').text(formatTimer(currentCooldown));
                $('#btnText').text(`Cooldown (${formatTimer(currentCooldown)})`);
            }
        }, 1000);
    }

    // =========================================================================
    // 4. STATUS POLLING
    // =========================================================================
    function startPollingStatus() {
        if (pollInterval) clearInterval(pollInterval);

        $('#btnRunTraining').prop('disabled', true);
        $('#btnIcon').html('<i class="fas fa-spinner fa-spin"></i>');
        $('#btnText').text('Training Sedang Berjalan...');
        $('#trainingStatusBadge')
            .removeClass('bg-success bg-secondary')
            .addClass('bg-warning text-dark')
            .text('Sedang Berjalan');

        pollInterval = setInterval(function () {
            $.ajax({
                url: config.statusUrl,
                method: 'GET',
                success: function (res) {
                    if (res.is_running) {
                        appendLog('Proses training di Python ML Engine masih berlangsung... [Job Active]', 'warning');
                    } else {
                        clearInterval(pollInterval);
                        isTrainingRunning = false;

                        if (res.latest_training) {
                            const lt = res.latest_training;
                            if (lt.status === 'success') {
                                appendLog(`✓ Training SUKSES! Kode: ${lt.kode} | Durasi: ${lt.durasi_detik}`, 'success');
                                appendLog(`Hasil Evaluasi: Random Forest MAE = ${lt.mae_rf} | XGBoost MAE = ${lt.mae_xgb}`, 'info');
                                appendLog(`Algoritma Terbaik Terpilih: ${lt.model_terbaik}`, 'success');

                                // Perbarui Mini Stats Card
                                $('#statLastKode').text(lt.kode);
                                $('#statLastDurasi').text(lt.durasi_detik);
                                $('#statLastMae').html(
                                    `<span class="text-success">${lt.mae_rf}</span> / <span class="text-warning">${lt.mae_xgb}</span>`
                                );
                                $('#statLastModel').text(lt.model_terbaik);
                                $('#compMaeRf').text(lt.mae_rf);
                                $('#compMaeXgb').text(lt.mae_xgb);

                                // Perbarui Split Info, Kecepatan Training & Grafik Feature Importance
                                if (lt.ml_analytics) {
                                    const an = lt.ml_analytics;
                                    if (an.split_info) {
                                        $('#splitSchemeText').text(an.split_info.scheme || '-');
                                        $('#splitTrainRows').text((an.split_info.train_rows || '-') + ' baris');
                                        $('#splitTestRows').text((an.split_info.test_rows || '-') + ' baris');
                                        if (an.split_info.train_date_start) {
                                            $('#splitTrainDates').text(`${an.split_info.train_date_start} s/d ${an.split_info.train_date_end}`);
                                            $('#splitTestDates').text(`${an.split_info.test_date_start} s/d ${an.split_info.test_date_end}`);
                                        }
                                    }
                                    if (an.training_time) {
                                        $('#compTimeRf').text((an.training_time.rf_seconds ?? '-') + 's');
                                        $('#compTimeXgb').text((an.training_time.xgb_seconds ?? '-') + 's');
                                        $('#compSizeRf').text((an.training_time.rf_model_size_kb ?? '-') + ' KB');
                                        $('#compSizeXgb').text((an.training_time.xgb_model_size_kb ?? '-') + ' KB');
                                    }
                                    if (an.feature_importance && an.feature_importance.length > 0) {
                                        renderFeatureImportanceChart(an.feature_importance);
                                    }
                                }
                            } else if (lt.status === 'failed') {
                                appendLog(`✗ Training GAGAL: ${lt.pesan_error || 'Terjadi kesalahan sistem'}`, 'error');
                            }
                        }

                        // Aktifkan cooldown jika ada
                        if (res.cooldown_remaining > 0) {
                            startCooldown(res.cooldown_remaining);
                        } else {
                            $('#btnRunTraining').prop('disabled', false);
                            $('#btnIcon').html('<i class="fas fa-play"></i>');
                            $('#btnText').text('Mulai Training Sekarang');
                            $('#trainingStatusBadge')
                                .removeClass('bg-warning bg-secondary')
                                .addClass('bg-success text-white')
                                .text('Siap');
                        }
                    }
                },
                error: function () {
                    appendLog('Gagal memeriksa status training ke server (HTTP error).', 'error');
                }
            });
        }, 3000);
    }

    // =========================================================================
    // 5. TRIGGER MANUAL TRAINING
    // =========================================================================
    $('#btnRunTraining').on('click', function () {
        if ($(this).prop('disabled')) return;

        appendLog('Mempersiapkan dataset & mengirim sinyal training manual ke server...', 'system');
        $('#btnRunTraining').prop('disabled', true);
        $('#btnIcon').html('<i class="fas fa-spinner fa-spin"></i>');
        $('#btnText').text('Menghubungkan ke ML Engine...');

        $.ajax({
            url: config.runUrl,
            method: 'POST',
            data: {
                _token: config.csrfToken
            },
            success: function (res) {
                appendLog(`✓ ${res.message}`, 'success');
                appendLog('Memulai pemantauan status proses training secara real-time...', 'dim');
                startPollingStatus();
            },
            error: function (xhr) {
                const res = xhr.responseJSON;
                const errMsg = res && res.message ? res.message : 'Terjadi kesalahan saat memicu training';

                appendLog(`✗ Validasi / Error (${xhr.status}): ${errMsg}`, 'error');

                if (res && res.status === 'cooldown' && res.remaining_seconds) {
                    startCooldown(res.remaining_seconds);
                } else if (res && res.status === 'running') {
                    startPollingStatus();
                } else {
                    $('#btnRunTraining').prop('disabled', false);
                    $('#btnIcon').html('<i class="fas fa-play"></i>');
                    $('#btnText').text('Mulai Training Sekarang');
                }
            }
        });
    });

    // =========================================================================
    // 6. INISIALISASI AWAL SAAT LOAD
    // =========================================================================
    if (isTrainingRunning) {
        appendLog('Menemukan sesi training aktif yang sedang berjalan di background...', 'warning');
        startPollingStatus();
    } else if (currentCooldown > 0) {
        startCooldown(currentCooldown);
    }
});
