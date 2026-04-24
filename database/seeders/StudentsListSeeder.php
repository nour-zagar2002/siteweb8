<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentsListSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            // 🎓 LICENCES - Sciences de l'Informatique
            ['student_number' => '2024001', 'full_name' => 'Mohamed Ben Ali', 'email' => 'mohamed.benali@isimg.tn', 'program' => 'Licence en Sciences de l\'Informatique'],
            ['student_number' => '2024002', 'full_name' => 'Sarra Trabelsi', 'email' => 'sarra.trabelsi@isimg.tn', 'program' => 'Licence en Sciences de l\'Informatique'],
            ['student_number' => '2024003', 'full_name' => 'Ahmed Kallel', 'email' => 'ahmed.kallel@isimg.tn', 'program' => 'Licence en Sciences de l\'Informatique'],
            ['student_number' => '2024004', 'full_name' => 'Leila Mansouri', 'email' => 'leila.mansouri@isimg.tn', 'program' => 'Licence en Sciences de l\'Informatique'],
            ['student_number' => '2024017', 'full_name' => 'Nour Zagar', 'email' => 'nour.zagar@isimg.tn', 'program' => 'Licence en Sciences de l\'Informatique'],

            // Licence en Ingénierie des Systèmes Informatiques (IoT)
            ['student_number' => '2024005', 'full_name' => 'Omar Gharbi', 'email' => 'omar.gharbi@isimg.tn', 'program' => 'Licence en Ingénierie des Systèmes Informatiques (IoT)'],
            ['student_number' => '2024006', 'full_name' => 'Nour Cherif', 'email' => 'nour.cherif@isimg.tn', 'program' => 'Licence en Ingénierie des Systèmes Informatiques (IoT)'],
            ['student_number' => '2024007', 'full_name' => 'Youssef Brahim', 'email' => 'youssef.brahim@isimg.tn', 'program' => 'Licence en Ingénierie des Systèmes Informatiques (IoT)'],
            ['student_number' => '2024008', 'full_name' => 'Mariem Saidi', 'email' => 'mariem.saidi@isimg.tn', 'program' => 'Licence en Ingénierie des Systèmes Informatiques (IoT)'],

            // Licence en Technologies de l'Information et des Télécommunications
            ['student_number' => '2024009', 'full_name' => 'Karim Jabri', 'email' => 'karim.jabri@isimg.tn', 'program' => 'Licence en Technologies de l\'Information et des Télécommunications'],
            ['student_number' => '2024010', 'full_name' => 'Fatma Zouari', 'email' => 'fatma.zouari@isimg.tn', 'program' => 'Licence en Technologies de l\'Information et des Télécommunications'],
            ['student_number' => '2024011', 'full_name' => 'Ali Haddad', 'email' => 'ali.haddad@isimg.tn', 'program' => 'Licence en Technologies de l\'Information et des Télécommunications'],
            ['student_number' => '2024012', 'full_name' => 'Salma Ben Jaafar', 'email' => 'salma.benjaafar@isimg.tn', 'program' => 'Licence en Technologies de l\'Information et des Télécommunications'],

            // Licence en Art et Médiation
            ['student_number' => '2024013', 'full_name' => 'Hamza Miled', 'email' => 'hamza.miled@isimg.tn', 'program' => 'Licence en Art et Médiation'],
            ['student_number' => '2024014', 'full_name' => 'Rania Khemakhem', 'email' => 'rania.khemakhem@isimg.tn', 'program' => 'Licence en Art et Médiation'],
            ['student_number' => '2024015', 'full_name' => 'Taha Ben Ahmed', 'email' => 'taha.benahmed@isimg.tn', 'program' => 'Licence en Art et Médiation'],
            ['student_number' => '2024016', 'full_name' => 'Emna Gharbi', 'email' => 'emna.gharbi@isimg.tn', 'program' => 'Licence en Art et Médiation'],

            // 🎯 MASTÈRES - Recherche en Sciences de l'Informatique et du Multimédia
            ['student_number' => '2023001', 'full_name' => 'Walid Karray', 'email' => 'walid.karray@isimg.tn', 'program' => 'Mastère de Recherche en Sciences de l\'Informatique et du Multimédia'],
            ['student_number' => '2023002', 'full_name' => 'Hajer Bensalem', 'email' => 'hajer.bensalem@isimg.tn', 'program' => 'Mastère de Recherche en Sciences de l\'Informatique et du Multimédia'],
            ['student_number' => '2023003', 'full_name' => 'Anis Ben Romdhane', 'email' => 'anis.benromdhane@isimg.tn', 'program' => 'Mastère de Recherche en Sciences de l\'Informatique et du Multimédia'],
            ['student_number' => '2023004', 'full_name' => 'Dorsaf Chaari', 'email' => 'dorsaf.chaari@isimg.tn', 'program' => 'Mastère de Recherche en Sciences de l\'Informatique et du Multimédia'],

            // Mastère Professionnel en Sécurité des Systèmes Informatiques
            ['student_number' => '2023005', 'full_name' => 'Bilel Ben Moussa', 'email' => 'bilel.benmoussa@isimg.tn', 'program' => 'Mastère Professionnel en Sécurité des Systèmes Informatiques'],
            ['student_number' => '2023006', 'full_name' => 'Ikram Ben Ali', 'email' => 'ikram.benali@isimg.tn', 'program' => 'Mastère Professionnel en Sécurité des Systèmes Informatiques'],
            ['student_number' => '2023007', 'full_name' => 'Mahdi Ben Said', 'email' => 'mahdi.bensaid@isimg.tn', 'program' => 'Mastère Professionnel en Sécurité des Systèmes Informatiques'],
            ['student_number' => '2023008', 'full_name' => 'Nourhene Frikha', 'email' => 'nourhene.frikha@isimg.tn', 'program' => 'Mastère Professionnel en Sécurité des Systèmes Informatiques'],

            // ⚙️ CYCLE INGÉNIEUR - Génie Logiciel et Systèmes d'Information
            ['student_number' => '2022001', 'full_name' => 'Sami Ben Othman', 'email' => 'sami.benothman@isimg.tn', 'program' => 'Génie Logiciel et Systèmes d\'Information'],
            ['student_number' => '2022002', 'full_name' => 'Eya Ben Amor', 'email' => 'eya.benamor@isimg.tn', 'program' => 'Génie Logiciel et Systèmes d\'Information'],
            ['student_number' => '2022003', 'full_name' => 'Firas Jaziri', 'email' => 'firas.jaziri@isimg.tn', 'program' => 'Génie Logiciel et Systèmes d\'Information'],
            ['student_number' => '2022004', 'full_name' => 'Rim Karray', 'email' => 'rim.karray@isimg.tn', 'program' => 'Génie Logiciel et Systèmes d\'Information'],

            // Systèmes Embarqués & IoT
            ['student_number' => '2022005', 'full_name' => 'Moez Ben Said', 'email' => 'moez.bensaid@isimg.tn', 'program' => 'Systèmes Embarqués & IoT'],
            ['student_number' => '2022006', 'full_name' => 'Sarra Gharbi', 'email' => 'sarra.gharbi@isimg.tn', 'program' => 'Systèmes Embarqués & IoT'],
            ['student_number' => '2022007', 'full_name' => 'Youssef Trabelsi', 'email' => 'youssef.trabelsi@isimg.tn', 'program' => 'Systèmes Embarqués & IoT'],
            ['student_number' => '2022008', 'full_name' => 'Emna Mansouri', 'email' => 'emna.mansouri@isimg.tn', 'program' => 'Systèmes Embarqués & IoT'],
        ];

        foreach ($students as $student) {
            DB::table('students_list')->insert([
                'student_number' => $student['student_number'],
                'full_name' => $student['full_name'],
                'email' => $student['email'],
                'program' => $student['program'],
                'is_registered' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}