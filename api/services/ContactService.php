<?php
class ContactService {
    private ContactRepository $contactRepo;

    public function __construct(ContactRepository $contactRepo) {
        $this->contactRepo = $contactRepo;
    }

    /**
     * Crea un contacto y lo vincula automáticamente al usuario
     */
    public function addContactToUser(int $userId, Contact $contact): bool {
        $contact->createdBy = $userId;
        $contactId = $this->contactRepo->create($contact);
        
        if ($contactId > 0) {
            return $this->contactRepo->assignToUser($userId, $contactId);
        }
        return false;
    }

    public function getMyContacts(int $userId): array {
        return $this->contactRepo->listByUser($userId);
    }

    public function removeContact(int $userId, int $contactId): bool {
        // Primero quitamos la relación de la agenda del usuario
        $this->contactRepo->removeFromUser($userId, $contactId);
        // Opcional: Si nadie más tiene ese contacto, podrías hacer soft delete
        return $this->contactRepo->delete($contactId);
    }
}
