<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\Designation;
use App\Models\Reason;
use App\Models\Vehicle;

class MasterDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed Companies
        $companies = [
            ['name' => 'ABC Shipping Ltd', 'address' => 'Colombo Port, Sri Lanka'],
            ['name' => 'XYZ Logistics', 'address' => 'Trincomalee Road, Colombo 03'],
            ['name' => 'Maritime Services Inc', 'address' => 'Port City, Colombo'],
            ['name' => 'SHIP TECH DIVERS', 'address' => 'No. 45, Harbour Road, Colombo 15'],
            ['name' => 'ASIA MARITIME', 'address' => 'No. 40, 2nd Floor, Sir Mohamed Macan Markar Mawatha, Colombo 03'],
            ['name' => 'SIYAMAK (PVT) LTD', 'address' => 'No. 40 1/27, 1st Floor, Metro Homes, Malay Street, Colombo 02'],
            ['name' => 'MARINE ENVIR PRO AUTHY', 'address' => 'No. 177, Nawala Road, Narahenpita, Colombo 05'],
            ['name' => 'TASHA INTERNATIONAL', 'address' => 'No. 28, Church Street, Fort, Colombo 01'],
            ['name' => 'GLOBAL MARINE ENT. LTD', 'address' => 'No. 88, Port Access Road, Colombo 15'],
            ['name' => 'SIYOMAC SHIPPING AGENCY', 'address' => 'No. 40 1/27, 1st Floor, Metro Homes, Malay Street, Colombo 02'],
            ['name' => 'DHARAKA MARINE CO. LTD', 'address' => 'No. 15, Marine Drive, Colombo 03'],
            ['name' => 'SEAPORT SERVICES PVT LTD', 'address' => 'Port Premises, Trincomalee Harbour, Trincomalee'],
            ['name' => 'PUBLIC PRIVATE PARTNER', 'address' => 'World Trade Center, Level 18, Echelon Square, Colombo 01'],
            ['name' => 'NANNA DAIL AND', 'address' => 'No. 12, Reclamation Road, Colombo 11'],
            ['name' => 'MERIDIAN GROUP', 'address' => 'No. 55, Janadhipathi Mawatha, Colombo 01'],
            ['name' => 'MERIDIAN MARINE SER. LTD', 'address' => 'No. 55/2, Janadhipathi Mawatha, Colombo 01'],
            ['name' => 'ANTIANIC SHIPPING LTD', 'address' => 'No. 64, York Street, Colombo 01'],
            ['name' => 'SLPA HEALTH OFFICE', 'address' => 'Port Health Office, Sri Lanka Ports Authority, Trincomalee'],
            ['name' => 'S.L.P.A', 'address' => 'Sri Lanka Ports Authority Head Office, Port of Trincomalee'],
            ['name' => 'Ceylon Shipping Corp Ltd', 'address' => 'No. 27, MICH Building, Sir Razik Fareed Mawatha, Colombo 01'],
            ['name' => 'Day Ship Services', 'address' => 'No. 19, Harbour Road, Trincomalee'],
            ['name' => 'AMARASIN STORES', 'address' => 'No. 42, Port Access Road, Trincomalee'],
            ['name' => 'GREENTOP (PVT) LTD', 'address' => 'No. 104, Kandy Road, Trincomalee'],
            ['name' => 'SIAM CITY CEMENT', 'address' => 'Cement Works, Trincomalee Port Complex, Trincomalee'],
            ['name' => 'JANAI (PVT) LTD', 'address' => 'No. 78, Dockyard Road, Trincomalee'],
            ['name' => 'INTERACTIVE MARITIME', 'address' => 'No. 22, Marine Drive, Colombo 04'],
            ['name' => 'MASTER DIVERS', 'address' => 'No. 282, Deans Road, Colombo 10'],
            ['name' => 'OCEANEERING PVT LTD', 'address' => 'No. 15, Level 3, Leyden Bastian Road, Colombo 01'],
            ['name' => 'INTERNATIONAL MARINE SER', 'address' => 'No. 34, Chaithya Road, Colombo 01'],
            ['name' => 'ROCAMORA', 'address' => 'No. 18, Inner Harbour Road, Trincomalee'],
            ['name' => 'SMART SHIPPING', 'address' => 'No. 62, Galle Road, Colombo 03'],
            ['name' => 'NOCK LINES LTD', 'address' => 'No. 110, Bristol Street, Colombo 01'],
            ['name' => 'NEPTUNE SHIP CHANDLERS', 'address' => 'No. 7, Customs Road, Trincomalee'],
            ['name' => 'LANKA TRCHN MARITIME', 'address' => 'No. 85, Dockyard Road, Trincomalee'],
            ['name' => 'RANGALA TISS MARINE SER', 'address' => 'No. 21, Port View Road, Trincomalee'],
            ['name' => 'Asset Garde', 'address' => 'No. 14, Sir Baron Jayathilaka Mawatha, Colombo 01'],
            ['name' => 'Navy', 'address' => 'SLN Dockyard, Eastern Naval Command, Trincomalee'],
            ['name' => 'Police', 'address' => 'Port Police Station, Sri Lanka Police, Trincomalee'],
            ['name' => 'Custom', 'address' => 'Sri Lanka Customs, Port Office, Trincomalee'],
            ['name' => 'Diamond', 'address' => 'No. 44, Commercial Street, Trincomalee'],
            ['name' => 'SEAL ENTERPRISE', 'address' => 'No. 19, Marine Gate, Port Complex, Trincomalee'],
            ['name' => 'Emergency Management', 'address' => 'Disaster Management Centre, District Secretariat, Trincomalee'],
            ['name' => 'Coast Conservation', 'address' => 'Coast Conservation Department, Coastal Zone Office, Trincomalee'],
            ['name' => 'UNILOA', 'address' => 'No. 33, Marine Drive, Colombo 03'],
            ['name' => 'D.P.R (PVT) LTD', 'address' => 'No. 58, Inner Harbour Road, Trincomalee'],
            ['name' => 'SRI NIMAL PAL AMAL LTD', 'address' => 'No. 72, Main Street, Trincomalee'],
            ['name' => 'LANKA SHIPPING & CO', 'address' => 'No. 12, York Street, Colombo 01'],
            ['name' => 'GEMINI TOURS AND TRAVELS', 'address' => 'No. 15, Sea View Road, Trincomalee'],
            ['name' => 'BILL', 'address' => 'Port Engineering Yard, Trincomalee'],
            ['name' => 'SRI MAHINOOAN MARITIME', 'address' => 'No. 89, Coast Road, Trincomalee'],
            ['name' => 'R.S Engineering', 'address' => 'No. 31, Workshop Road, Trincomalee Harbour'],
            ['name' => 'RING LASHEN LTD', 'address' => 'No. 45, Dock Road, Trincomalee'],
            ['name' => 'Night Movement', 'address' => 'Security & Operations Wing, Port Authority, Trincomalee'],
            ['name' => 'Marine Agencies Ltd', 'address' => 'No. 50, Harbour Approach Road, Trincomalee'],
            ['name' => 'Wickrama Lanka Ltd', 'address' => 'No. 67, Dockyard Road, Trincomalee'],
            ['name' => 'UVL Agencies', 'address' => 'No. 23, Fort Frederick Road, Trincomalee'],
            ['name' => 'A.B.C CONTINENTAL SHIPPING', 'address' => 'No. 92, Chatham Street, Colombo 01'],
            ['name' => 'COLOMBO WORLD', 'address' => 'No. 115, Sir Chittampalam A Gardiner Mawatha, Colombo 02'],
            ['name' => 'S.H. WILSON', 'address' => 'No. 24, Reclamation Road, Colombo 11'],
            ['name' => 'S.H. WILSON & CO', 'address' => 'No. 24/A, Reclamation Road, Colombo 11'],
            ['name' => 'ASH TOURS & TRANSPORT', 'address' => 'No. 18, Court Road, Trincomalee'],
            ['name' => 'SRI NATH NAVAL & CORP (PVT) LTD', 'address' => 'No. 73, Naval Dockyard Road, Trincomalee'],
            ['name' => 'ASK INTERNATIONAL', 'address' => 'No. 56, Level 2, Galle Road, Colombo 03'],
            ['name' => 'IVAIZ SHIPPING', 'address' => 'No. 81, Marine Drive, Colombo 04'],
            ['name' => 'R.S.G Depot', 'address' => 'Goods Yard, Port Authority, Trincomalee'],
            ['name' => 'Algifari Maritime', 'address' => 'No. 37, Moor Street, Trincomalee'],
            ['name' => 'Night Pass', 'address' => 'Port Entry Pass Office, Main Gate, Trincomalee Port'],
            ['name' => 'DUS', 'address' => 'Port Security Services, Trincomalee'],
            ['name' => 'Pigion Pass', 'address' => 'Gate Control Section, Trincomalee Harbour'],
            ['name' => 'Custom & Reva', 'address' => 'Revenue & Customs Wharf Office, Trincomalee Port'],
            ['name' => 'JETM Resort', 'address' => 'Beach Road, Nilaveli, Trincomalee'],
            ['name' => 'Mediazath', 'address' => 'No. 14, Post Office Road, Trincomalee'],
            ['name' => 'Labutu', 'address' => 'Marine Supply Base, Port of Trincomalee'],
            ['name' => 'Mocooda', 'address' => 'Maritime Logistics Base, Trincomalee'],
            ['name' => 'Mikem', 'address' => 'No. 29, Industrial Zone, Trincomalee'],
            ['name' => 'Name Sri', 'address' => 'No. 84, Main Street, Trincomalee'],
            ['name' => 'Night', 'address' => 'Night Operations Division, Port Control, Trincomalee'],
            ['name' => 'Poraldiya', 'address' => 'Coastal Marine Terminal, Trincomalee'],
            ['name' => 'Port Agency', 'address' => 'Agency Wharf Building, Trincomalee Port'],
            ['name' => 'Prudential', 'address' => 'Level 5, Ceylinco House, Colombo 01'],
            ['name' => 'Rahma Araknalaka', 'address' => 'No. 102, Kandy Road, Trincomalee'],
            ['name' => 'Rubber Pvt', 'address' => 'Industrial Estate, China Bay, Trincomalee'],
            ['name' => 'Seascope', 'address' => 'No. 48, Sea Avenue, Colombo 03'],
            ['name' => 'Sea Staff', 'address' => 'Marine Crew Quarters, Dockyard, Trincomalee'],
            ['name' => 'Severt Sail', 'address' => 'No. 12, Marina Promenade, Trincomalee'],
            ['name' => 'Sobe', 'address' => 'No. 35, Harbour Front, Trincomalee'],
            ['name' => 'S.R.I', 'address' => 'Sri Lanka Shipping Registry, Port Office, Trincomalee'],
            ['name' => 'S.R.I Logistic', 'address' => 'Container Terminal Yard, Trincomalee Port'],
            ['name' => 'Siriglal Shipping', 'address' => 'No. 63, Dock Road, Trincomalee'],
            ['name' => 'SLPA Cashsheet', 'address' => 'Finance & Revenue Division, SLPA, Trincomalee'],
            ['name' => 'Sri Fishery', 'address' => 'Fisheries Harbour Complex, Trincomalee'],
            ['name' => 'Temp', 'address' => 'Temporary Contractor Services, SLPA, Trincomalee'],
            ['name' => 'Vm Ocean', 'address' => 'No. 91, Ocean View Drive, Trincomalee'],
            ['name' => 'Vilkomman', 'address' => 'Shipping Services Base, Trincomalee Port'],
            ['name' => 'Wishwwe', 'address' => 'No. 41, Central Road, Trincomalee'],
            ['name' => 'Fisher', 'address' => 'Ceylon Fisheries Corporation, Trincomalee Harbour'],
            ['name' => 'CHAMINDA TRANSPORT', 'address' => 'No. 52, New Port Road, Trincomalee'],
            ['name' => 'LANKA MARINE SERVICES', 'address' => 'No. 69, Walls Lane, Colombo 15'],
            ['name' => 'OCEAN COMBO LTD', 'address' => 'No. 14, Commercial Wharf, Trincomalee'],
            ['name' => 'FREEDOM OF HIGH SEAS LTD', 'address' => 'No. 11, Light House Road, Trincomalee'],
            ['name' => 'MAVINCO MARITIME', 'address' => 'No. 27, Marine Drive, Trincomalee'],
            ['name' => 'Crescent Lanka Shipping', 'address' => 'No. 38, Church Street, Colombo 01'],
            ['name' => 'Navesco Maritime Ltd', 'address' => 'No. 51, Leyden Bastian Road, Colombo 01'],
            ['name' => 'Savi Lanka Shipping Ltd', 'address' => 'No. 16, Port View Terrace, Trincomalee'],
            ['name' => 'MRN Engineering (Pvt) Ltd', 'address' => 'Marine Engineering Yard, China Bay, Trincomalee'],
            ['name' => 'ABEC PHOENIX SHIP. LTD', 'address' => 'No. 80, Bristol Street, Colombo 01'],
            ['name' => 'EMERGENCY MAINTEERING', 'address' => 'Port Maintenance & Emergency Depot, Trincomalee'],
            ['name' => 'SMATECH MARINE (LKA) LTD', 'address' => 'No. 74, Harbour View, Trincomalee'],
            ['name' => 'OCEAN LINE ENTERPRISES', 'address' => 'No. 36, Port Access Highway, Trincomalee'],
            ['name' => 'OCENAN (PVT) LTD', 'address' => 'No. 25, Marine Complex, Trincomalee'],
            ['name' => 'UDAYA CONSTRUCTION', 'address' => 'No. 112, Kandy Road, Trincomalee'],
            ['name' => 'IKL SHIPPING', 'address' => 'No. 49, Moor Street, Trincomalee'],
            ['name' => 'Maya Construction', 'address' => 'No. 83, Inner Harbour Road, Trincomalee'],
            ['name' => 'Savi Ferry', 'address' => 'Passenger Ferry Jetty, Trincomalee Harbour'],
            ['name' => 'MARBAAR MARITIME', 'address' => 'No. 60, Dockyard Road, Trincomalee'],
            ['name' => 'ALPHA GLOBAL', 'address' => 'World Trade Center, Level 24, West Tower, Colombo 01'],
            ['name' => 'Meriqean Trading CE Ltd', 'address' => 'No. 33, Janadhipathi Mawatha, Colombo 01'],
            ['name' => 'Crown Shipping Pvt Ltd', 'address' => 'No. 17, Sea Street, Colombo 11'],
            ['name' => 'Hotel Solutions Pvt Ltd', 'address' => 'No. 45, Beach Road, Trincomalee'],
            ['name' => 'JD Consultants Pvt Ltd', 'address' => 'No. 28, Flower Road, Colombo 07'],
            ['name' => 'ASHA AGENCIES LTD', 'address' => 'No. 72, C.W.W. Kannangara Mawatha, Colombo 07'],
            ['name' => 'CEYLON SHIPPING CORP LTD', 'address' => 'No. 27, MICH Building, Sir Razik Fareed Mawatha, Colombo 01'],
        ];

        foreach ($companies as $company) {
            Company::updateOrCreate(['name' => $company['name']], $company);
        }

        // Seed Designations
        $designations = [
            ['name' => 'Manager'],
            ['name' => 'Supervisor'],
            ['name' => 'Officer'],
            ['name' => 'Driver'],
            ['name' => 'Operator'],
            ['name' => 'Work Superintendent'],
            ['name' => 'Superintendent'],
            ['name' => 'Skipping'],
            ['name' => 'Worker'],
            ['name' => 'Executive'],
            ['name' => 'Excutive'],
            ['name' => 'Skipper'],
            ['name' => 'Doctor'],
            ['name' => 'Nurse'],
            ['name' => 'Government Analyst'],
            ['name' => 'Diver'],
            ['name' => 'Deck Men'],
            ['name' => 'Electrician'],
            ['name' => 'Engineer'],
            ['name' => 'Master'],
            ['name' => 'Welder'],
            ['name' => 'Security'],
            ['name' => 'Operation Executive'],
            ['name' => 'Operations Executive'],
            ['name' => 'Helper'],
            ['name' => 'TRAINING'],
            ['name' => 'Chairman'],
            ['name' => 'Managing Director'],
            ['name' => 'Director Operations'],
            ['name' => 'Director op'],
            ['name' => 'GUIDE'],
            ['name' => 'AIDE'],
            ['name' => 'Weapon Custodian'],
            ['name' => 'CARPENTER'],
            ['name' => 'PERSON'],
            ['name' => 'SUPERVISER'],
            ['name' => 'TECHNICIAN'],
            ['name' => 'TECHNITION'],
            ['name' => 'OFFICER'],
            ['name' => 'Clerk Assistant'],
            ['name' => 'Work Assistant'],
            ['name' => 'Management Asst'],
            ['name' => 'STAFF'],
            ['name' => 'Motor Launch Driver'],
            ['name' => 'Labour'],
            ['name' => 'Labor'],
            ['name' => 'Cleaner'],
            ['name' => 'Surveyor'],
            ['name' => 'Survayar'],
            ['name' => 'Tug Crew'],
            ['name' => 'CLEANING'],
            ['name' => 'SEA MARSHAL'],
            ['name' => 'PROPITER'],
            ['name' => 'Motor Man'],
            ['name' => 'Loading'],
            ['name' => 'AUDIT'],
            ['name' => 'IT'],
            ['name' => 'SUPPLY OFFICER'],
            ['name' => 'Machine operator (Metal)'],
            ['name' => 'Cleaning'],
        ];

        foreach ($designations as $designation) {
            Designation::firstOrCreate(['name' => $designation['name']], $designation);
        }

        // Seed Reasons
        $reasons = [
            ['name' => 'Official Duty'],
            ['name' => 'Cargo Inspection'],
            ['name' => 'Maintenance Work'],
            ['name' => 'Emergency Response'],
            ['name' => 'Delivery'],
        ];

        foreach ($reasons as $reason) {
            Reason::firstOrCreate($reason);
        }

        // Seed Vehicles
        $vehicles = [
            ['name' => 'Car', 'code' => 'CAR', 'rate' => 500.00],
            ['name' => 'Van', 'code' => 'VAN', 'rate' => 750.00],
            ['name' => 'Truck', 'code' => 'TRUCK', 'rate' => 1000.00],
            ['name' => 'Bus', 'code' => 'BUS', 'rate' => 1200.00],
            ['name' => 'Motorcycle', 'code' => 'BIKE', 'rate' => 300.00],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::firstOrCreate(['code' => $vehicle['code']], $vehicle);
        }

        $this->command->info('Master data seeded successfully!');
    }
}
