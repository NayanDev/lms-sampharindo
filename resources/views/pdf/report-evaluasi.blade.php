<!DOCTYPE html>
<html lang="en">


<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$title}}</title>

</head>

<style>
    .table-pdf {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
    }

    .table-pdf thead {
        background: #f5f5f5;
    }

    .table-pdf th {
        padding: 4px;
    }

    td {
        padding: 4px;
    }
    .page-break { page-break-before: always; }

</style>

<body>
    <table border="1px" class='table-pdf' style="margin-bottom: 20px">
        <tr>
            <div style="text-align: right; font-size: 25px; font-weight: bold; margin-bottom: 40px; margin-top: 40px; margin-right: 10px">
                {{ isset($title) ? $title : 'Default Title' }}
            </div>
        </tr>
    </table>
    <p>Perihal : <b>{{ isset($title) ? $title : 'Default Title' }}</b></p>

    Kepada Yth.<br>
    Pimpinan Perusahaan Direksi / Top Manajemen<br>
    <b>PT. SAMPHARINDO PERDANA<br>
        Semarang - Jawa Tengah</b><br><br><br>
    Dengan Hormat, <br>
    <p>Berdasarkan pelatihan yang telah dilaksanakan oleh divisi SDM & UMUM-K3 Pada Tanggal 19 Mei 2023,
        kami laporkan sebagai berikut :</p>
    <table border="1px" class='table-pdf'>
        <tbody>
            <tr>
                <td>NO</td>
                <td>MATERI PELATIHAN</td>
                <td>SASARAN</td>
                <td>KETERANGAN</td>
            </tr>
            <tr>
                <td>1.</td>
                <td>{{$event->name}}</td>
                <td>
                    <p>Peserta diharapkan mampu mengaplikasikan materi pelatihan dalam bekerja sehari - hari & mampu menjadi teladan</p>
                </td>
                <td>
                    <p>Usulan Pelatihan, Daftar Hadir Peserta Pelatihan/Undangan Pelatihan & Evaluasi Pelatihan, terlampir.</p>
                </td>
            </tr>

        </tbody>
    </table>
    <p>Demikian laporan pelatihan internal ini kami sampaikan untuk menjadi bahan pertimbangan
        didalam pengambilan keputusan lebih lanjut. Atas perhatiannya kami ucapkan terima kasih.</p>
    <br><br><br>
    <p>Semarang, 23 Mei 2023</p>
    <p>Dilaporkan Oleh,</p>
    <br>
    <br>
    <br>
    <br>
    <b>SARJONO</b>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <!-- HALAMAN 2  -->
    <table border="1px" class='table-pdf' style="margin-bottom: 20px">
        <tr>
            <div style="text-align: right; font-size: 25px; font-weight: bold; margin-bottom: 40px; margin-top: 40px; margin-right: 10px">
                {{ isset($title2) ? $title2 : 'Default Title' }}
            </div>
        </tr>
    </table>
    <p>No. : 354/SP/DUP/X/2023<br>
        Perihal : Perintah Pelatihan</p>
    <p>Berdasarkan Usulan Divisi Produksi, maka kami menugaskan nama tersebut dibawah ini :</p>
    <table border="1px" class='table-pdf'>
        <tbody>
            <tr>
                <td>NO</td>
                <td>NAMA</td>
                <td>DIVISI/BAGIAN</td>
                <td>TADA TANGAN</td>
                <td>KETERANGAN</td>

            </tr>
            @foreach($participants as $key => $participant)
            <tr>
                <td>{{$key+1}}</td>
                <td>{{$participant->name}}</td>
                <td>{{$participant->department}}</td>
                <td>{{$participant->check_in_at}}</td>
                <td>
                    @if ($participant->check_in_at)
                    Hadir
                    @else
                    Tidak Hadir
                    @endif
                </td>
            </tr>
            @endforeach

        </tbody>
    </table>
    <p>Untuk mengikutin "Pelatihan/Sosialisasi Jobdesk Produksi" pada hari Jum'at 06 Oktober 2023, Pukul : 15.30 WIB - Selesai,bertempat di R. Meeting Manufaktur Lt. 2<br>
        Demikian Surat Perintah Pelatihan ini dibuat agar dilaksanakan dengan penuh tanggung jawab. Atas perhatiannya kami ucapkan terimakasih.</p>
    <br>
    Semarang, 06 Oktober 2023<br>

    <table class='table-pdf'>
        <tbody>
            <tr>
                <td>Hormat Kami, <br>
                    <br>
                    <br>
                    <br>
                    <b>SARJONO</b><br>
                    Manager Umum & SDM
                </td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>Disetujui, <br>
                    <br>
                    <br>
                    <br>
                    <b>MAKMURI YUSIN</b><br>
                    Direktur Umum & SDM
                </td>
            </tr>
        </tbody>
    </table>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>

    @foreach($participants as $key => $participant)
    <!-- HALAMAN 3  -->
    <table class='table-pdf page-break' style="margin-bottom: 20px;border: 1px solid black">
        <tr>
            <div style="text-align: left; font-size: 25px; font-weight: bold; margin-bottom: 40px; margin-top: 40px; margin-left: 10px;">
                {{ isset($title3) ? $title3 : 'Default Title' }}
            </div>
        </tr>
    </table>
    <table class='table-pdf' style="border: 1px solid black">
        <tbody>
            <tr>
                <td><b>I. Peserta Pelatihan</b></td>
            </tr>

        </tbody>
    </table>
    <table class='table-pdf' style="border: 1px solid black">
        <tbody>
            <tr>
                <td>1. Nama : {{$participant->name}} </td>
                <td>5. Pembicara : {{$event->pembicara}}</td>
            </tr>
            <tr>
                <td>2. Divisi / Bagian : Produksi</td>
                <td>6. Tempat : Ruang Meeting Office Lt.2</td>
            </tr>
            <tr>
                <td>3. Jenis Pelatihan : CPOB</td>
                <td>7. Hari / Tanggal : Jum'at 19 Mei 2023</td>
            </tr>
            <tr>
                <td>4. Penyelenggara : SDM</td>
                <td></td>
            </tr>

        </tbody>
    </table>
    <table class='table-pdf' style="border: 1px solid black">
        <tbody>
            <tr>
                <td><b>II. Evaluasi Penyelenggara Pelatihan *) Diisi Oleh Peserta Pelatihan</b></td>
            </tr>

        </tbody>
    </table>
    <table border="1px" class='table-pdf' style="border: 1px solid black">
        <tbody>
            <tr>
                <td style="width: 5%;">No.</td>
                <td style="width: 45%;">URAIAN</td>
                <td style="width: 45%;">
                    PENILAIAN
                    <div>
                    @foreach(range('A','D') as $range)
                        <div style=" width:15px; height:15px; display:inline-block;">
                        {{$range}}
                        </div>
                    @endforeach
                    </div>
                </td>
                <td style="width: 5%;">PRE TEST</td>
            </tr>
            @foreach($masterFeedback as $key => $mf)
            <tr>
                <td>{{$key+1}}</td>
                <td>{{$mf->name}}</td>
                <td>
                    
                    <div>
                    @foreach(range('A','D') as $range)
                        <div style="border:1px solid black; width:15px; height:15px; display:inline-block;">
                        @if(is_array(json_decode($participant->feedback, true)))
                            @php
                            $feedback = json_decode($participant->feedback, true);
                            @endphp
                            @if($range == $feedback[$mf->id])
                            v
                            @else
                            &nbsp;
                            @endif
                        @endif
                        </div>
                    @endforeach
                    </div>
                   
                </td>
                <td></td>
            </tr>
            @endforeach
    </table>
    <table class='table-pdf'>
        <tbody>
            <tr>
                <td>Peserta Pelatihan,</td>
                <td>Catatan :</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <br>
            <br>
            <a>.............................. </a>
        </tbody>
    </table>

    </tbody>
    <table class='table-pdf' style="border: 1px solid black">
        <tbody>
            <tr>
                <td><b>III. Evaluasi Penyelenggara Pelatihan *) Diisi Oleh Penyelenggara Pelatihan / Pembicara</b></td>
            </tr>
        </tbody>
    </table>
    <table border="1px" class='table-pdf' style="border: 1px solid black">
        <tbody>
            <tr>
                <td style="width: 5%;">No.</td>
                <td style="width: 45%;">URAIAN</td>
                <td style="width: 45%;">PENILAIAN</td>
                <td style="width: 5%;">KESIMPULAN PENILAIAN</td>
            </tr>
            <tr>
                <td>1</td>
                <td>Penguasaan Teori</td>
                <td>⬜⬜⬜ </td>
                <td></td>
            </tr>
            <tr>
                <td>2</td>
                <td>Penguasaan Praktek</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>3</td>
                <td>Kedisiplinan & Prilaku</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>4</td>
                <td>Evaluasi Implementasi</td>
                <td></td>
                <td></td>
            </tr>

    </table>
    <table style="width: 100%;">
        <tr>
            <td style="width: 50%; vertical-align: top;"> <!-- Kolom pertama -->
                Semarang, ......................<br>
                Penyelenggara Pelatihan,<br>
                <br>
                <br>
                <br>
                .................................
                <br>

            </td>
            <td style="width: 50%; vertical-align: top;"> <!-- Kolom kedua -->
                <br>Pembicara / Pemimpin
                <br>
                <br>
                <br>
                <br>
                .................................
                <br>
                <br>
                <br>
                <br>
            </td>
        </tr>
    </table>


    <table class='table-pdf' style="border: 1px solid black">
        <tbody>
            <tr>
                <td>1. Nama : Rahma Fatmasari </td>
                <td>5. Pembicara : Zida Ulya Safira</td>
            </tr>
            <tr>
                <td>2. Divisi / Bagian : Produksi</td>
                <td>6. Tempat : Ruang Meeting Office Lt.2</td>
            </tr>
            <tr>
                <td>3. Jenis Pelatihan : CPOB</td>
                <td>7. Hari / Tanggal : Jum'at 19 Mei 2023</td>
            </tr>
            <tr>
                <td>4. Penyelenggara : SDM</td>
                <td></td>
            </tr>

        </tbody>
    </table>
    <table border="1px" class='table-pdf' style="border: 1px solid black">

        <tbody>


        </tbody>
    </table>

    <br>
    <a><b>I. Aspek Teknis Pekerjaan</b></a>


    <table border="1px" class='table-pdf' style="border: 1px solid black">
        <thead>
            <td style="width: 5%;">NO</td>
            <td style="width: 85%;">ASPEK EVALUASI PENILAIAN</td>
            <td style="width: 5%;">P.I</td>
            <td style="width: 5%;">P.II</td>
        </thead>
        <tbody>

            <tr>
                <td>1</td>
                <td>Efektifitas & Efisiensi Kerja</td>
                <td>12</td>
                <td>12</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Ketepatan Waktu dalam menyelesaikan tugas</td>
                <td>12</td>
                <td>12</td>
            </tr>
            <tr>
                <td>3</td>
                <td>Kemampuan mencapai target / Standar Perusahaan</td>
                <td>12</td>
                <td>12</td>
            </tr>
        </tbody>
    </table>
    <br>
    <a><b>II. Aspek Non Teknis Pekerjaan</b></a>

    <table border="1px" class='table-pdf' style="border: 1px solid black">
        <thead>
            <td style="width: 5%;">NO</td>
            <td style="width: 85%;">ASPEK EVALUASI PENILAIAN</td>
            <td style="width: 5%;">P.I</td>
            <td style="width: 5%;">P.II</td>
        </thead>
        <tbody>

            <tr>
                <td>1</td>
                <td>Tertib Administrasi</td>
                <td>12</td>
                <td>12</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Ketepatan Waktu Dalam Menyelesaikan Tugas</td>
                <td>12</td>
                <td>12</td>
            </tr>
            <tr>
                <td>3</td>
                <td>Kerjasama / Koordinasi antar Bagian</td>
                <td>12</td>
                <td>12</td>
            </tr>
    </table>
    <br>
    <a><b>III. Aspek Kepribadian</b></a>
    <table border="1px" class='table-pdf' style="border: 1px solid black">
        <thead>
            <td style="width: 5%;">NO</td>
            <td style="width: 85%;">ASPEK EVALUASI PENILAIAN</td>
            <td style="width: 5%;">P.I</td>
            <td style="width: 5%;">P.II</td>
        </thead>
        <tbody>

            <tr>
                <td>1</td>
                <td>Perilaku</td>
                <td>12</td>
                <td>12</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Kedisiplinan</td>
                <td>12</td>
                <td>12</td>
            </tr>
            <tr>
                <td>3</td>
                <td>Tanggung Jawab & Loyalitas</td>
                <td>12</td>
                <td>12</td>
            </tr>
            <tr>
                <td>4</td>
                <td>Ketaatan terhadap instruksi kerja</td>
                <td>12</td>
                <td>12</td>
            </tr>
    </table>
    <br>
    <a><b>VI. Aspek Kepemimpian</b></a>
    <table border="1px" class='table-pdf' style="border: 1px solid black">
        <thead>
            <td style="width: 5%;">NO</td>
            <td style="width: 85%;">ASPEK EVALUASI PENILAIAN</td>
            <td style="width: 5%;">P.I</td>
            <td style="width: 5%;">P.II</td>
        </thead>
        <tbody>

            <tr>
                <td>1</td>
                <td>Koordinasi Bawahan</td>
                <td>12</td>
                <td>12</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Kontrol / Pengendalian Bawahan</td>
                <td>12</td>
                <td>12</td>
            </tr>
            <tr>
                <td>3</td>
                <td>Evaluasi dan Pembinaan Bawahan</td>
                <td>12</td>
                <td>12</td>
            </tr>
            <tr>
                <td>4</td>
                <td>Delegasi Tanggung Jawab dan Wewenang</td>
                <td>12</td>
                <td>12</td>
            </tr>
            <tr>
                <td>5</td>
                <td>Kecepatan dan Ketepatan Pengambilan keputusan</td>
                <td>12</td>
                <td>12</td>
            </tr>
    </table>

    @endforeach


</body>

</html>