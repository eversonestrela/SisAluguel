<?php

namespace Services;

use Repositories\PropertyRepository;
use Core\Logger;

class PropertyService
{
    private PropertyRepository $properties;

    public function __construct()
    {
        $this->properties = new PropertyRepository();
    }

    public function create(array $data, ?array $photo = null): int
    {
        $photoPath = null;
        if ($photo && $photo['error'] === UPLOAD_ERR_OK) {
            $photoPath = $this->uploadPhoto($photo);
        }

        $id = $this->properties->insert([
            'owner_id'      => $data['owner_id'],
            'title'         => $data['title'],
            'description'   => $data['description']   ?? '',
            'address'       => $data['address'],
            'number'        => $data['number']         ?? '',
            'complement'    => $data['complement']     ?? '',
            'neighborhood'  => $data['neighborhood']   ?? '',
            'city'          => $data['city'],
            'state'         => $data['state'],
            'zip'           => $data['zip'],
            'type'          => $data['type'],
            'bedrooms'      => (int)($data['bedrooms']   ?? 0),
            'bathrooms'     => (int)($data['bathrooms']  ?? 0),
            'parking'       => (int)($data['parking']    ?? 0),
            'area'          => $data['area']             ?? null,
            'rent_value'    => $data['rent_value'],
            'deposit_value' => $data['deposit_value']   ?? 0,
            'status'        => $data['status']           ?? 'available',
            'photo'         => $photoPath,
        ]);

        Logger::log('property_created', "Imóvel #{$id} cadastrado.");
        return $id;
    }

    public function update(int $id, array $data, ?array $photo = null): void
    {
        if ($photo && $photo['error'] === UPLOAD_ERR_OK) {
            $data['photo'] = $this->uploadPhoto($photo);
        }

        $this->properties->update($id, $data);
        Logger::log('property_updated', "Imóvel #{$id} atualizado.");
    }

    public function delete(int $id): void
    {
        $this->properties->update($id, ['status' => 'inactive']);
        Logger::log('property_deleted', "Imóvel #{$id} inativado.");
    }

    private function uploadPhoto(array $file): string
    {
        $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ext, $allowed, true)) {
            throw new \InvalidArgumentException('Formato de foto inválido. Use JPG, PNG ou WEBP.');
        }

        if ($file['size'] > 5 * 1024 * 1024) {
            throw new \InvalidArgumentException('Foto muito grande. Máximo 5 MB.');
        }

        $dir = PUBLIC_PATH . '/uploads/properties';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = 'property_' . time() . '_' . random_int(1000, 9999) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $filename)) {
            throw new \RuntimeException('Falha ao salvar a imagem.');
        }

        return "/uploads/properties/{$filename}";
    }
}
