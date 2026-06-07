<?php

namespace App\Controllers\API;

use App\Controllers\BaseController;

class Upload extends BaseController
{
    public function index()
    {
        $request = $this->request;
        if ($request->getMethod() == "post") {
            $data_post = $_POST;
            $input = $this->validate(['file' => 'uploaded[file]|max_size[file,5000]|mime_in[file,image/jpg,image/jpeg,image/png],']);

            if (!$input) {
                $data['validation'] = $this->validator;
                return $this->response->setStatusCode("404")->setJSON(["message" => "File Dokumen / Foto / Gambar Harus Format JPG / JPEG Dan Ukuran File Tidak Boleh Melebihi 5000 KB"]);
            }

            if (!file_exists(getcwd() . "/upload/" . $data_post['path'])) {
                mkdir(getcwd() . "/upload/" . $data_post['path'], 0777, true);
            }

            if (file_exists(getcwd() . "/upload/" . $data_post['path'] . "/" . $data_post['file_name'] . ".jpg")) {
                unlink(getcwd() . "/upload/" . $data_post['path'] . "/" . $data_post['file_name'] . ".jpg");
            }

            $file = $request->getFile("file")->move(getcwd() . "/upload/" . $data_post['path'] . "/", $data_post['file_name'] . ".jpg");
            if (!$file) {
                return $this->response->setStatusCode("404")->setJSON(["message" => "Foto / Gambar / Dokumen Gagal Diupload"]);
            }

            return $this->response->setStatusCode(200)->setJSON(["message" => "File Berhasil Diupload"]);
        }
    }
}
