<?php
// Oi roloi ths efarmoghs, oi kwdikoi eggrafhs kai to menou kathe rolou.
// Ola osa aforoun tous rolous vriskontai se ena arxeio (upshlh sunoxh / cohesion).

// Idia id me ton pinaka roles ths vashs.
const ROLE_MEMBER = 1;
const ROLE_LIBRARIAN = 2;

/**
 * Summary of registration_code_for_role
 * Epistrefei ton eidiko kwdiko eggrafhs pou exei dwsei h Dieuthunsh ths vivliothhkhs
 * gia kathe rolo. Oi kwdikoi uparxoun mono ston server (PHP) kai oxi sth JavaScript,
 * wste na mh fainontai me "View Source" ston browser.
 * @param int $role_id ROLE_MEMBER h ROLE_LIBRARIAN
 * @return string O kwdikos eggrafhs h keno string an o rolos den uparxei.
 */
function registration_code_for_role(int $role_id): string {
    if ($role_id === ROLE_MEMBER) {
        return 'MEMB2026';
    }
    if ($role_id === ROLE_LIBRARIAN) {
        return 'LIBR2026';
    }
    return '';
}

/**
 * Summary of role_label
 * Epistrefei to onoma tou rolou opws to vlepei o xrhsths.
 * @param int $role_id
 * @return string "Melos" h "Vivliothhkonomos"
 */
function role_label(int $role_id): string {
    if ($role_id === ROLE_LIBRARIAN) {
        return 'Βιβλιοθηκονόμος';
    }
    return 'Μέλος';
}

/**
 * Summary of menu_for_role
 * Epistrefei tis epiloges tou menou gia kathe rolo.
 * To idio array xrhsimopoieitai apo to navbar kai apo tis kartes tou dashboard
 * (epanaxrhsimopoihsh kwdika: an prostethei selida, allazei mono edw).
 * Kathe epilogh exei: url (diadromh apo ton fakelo ths efarmoghs), label (titlos)
 * kai description (suntomh perigrafh gia thn karta tou dashboard).
 * @param int $role_id
 * @return array<int, array<string, string>>
 */
function menu_for_role(int $role_id): array {
    if ($role_id === ROLE_LIBRARIAN) {
        return [
            ['url' => 'librarian/books.php', 'label' => 'Διαχείριση βιβλίων', 'description' => 'Προσθήκη, επεξεργασία και διαγραφή αντιτύπων.'],
            ['url' => 'librarian/reservations.php', 'label' => 'Κρατήσεις', 'description' => 'Προβολή και διαχείριση όλων των κρατήσεων.'],
            ['url' => 'librarian/loans.php', 'label' => 'Δανεισμοί', 'description' => 'Καταχώριση δανεισμών και επιστροφών.'],
            ['url' => 'librarian/members.php', 'label' => 'Μέλη', 'description' => 'Λίστα των εγγεγραμμένων μελών.']
        ];
    }
    return [
        ['url' => 'member/catalog.php', 'label' => 'Κατάλογος βιβλίων', 'description' => 'Αναζήτηση βιβλίων και διαθεσιμότητας.'],
        ['url' => 'member/reservations.php', 'label' => 'Οι κρατήσεις μου', 'description' => 'Οι ενεργές και οι παλιές σας κρατήσεις.'],
        ['url' => 'member/loans.php', 'label' => 'Οι δανεισμοί μου', 'description' => 'Τα βιβλία που έχετε δανειστεί.']
    ];
}
