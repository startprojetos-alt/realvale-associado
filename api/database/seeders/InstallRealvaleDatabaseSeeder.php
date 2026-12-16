<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class InstallRealvaleDatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
      /*01*/$this->call(StatesTableSeeder::class);
      /*02*/$this->call(CitiesTableSeeder::class);
      /*03*/$this->call(BanksTableSeeder::class);
      /*04*/$this->call(AddressesTableSeeder::class);
      /*06*/$this->call(RegionalTableSeeder::class);
      /*07*/$this->call(AutomakersTableSeeder::class);
      /*08*/$this->call(DesignsTableSeeder::class);
      /*05*/$this->call(PriceTablesTableSeeder::class);
      /*09*/$this->call(PlansTableSeeder::class);
      /*11*/$this->call(CooperativesTableSeeder::class);
      /*17*/$this->call(PermissionsTableSeeder::class);
      /*12*/$this->call(UsersTableSeeder::class);
      /*11*/$this->call(AccountsTableSeeder::class);
      /*10*/$this->call(VehiclesTableSeeder::class);
      /*13*/$this->call(ProductsTableSeeder::class);
      /*14*/$this->call(TablesTableSeeder::class);
      /*15*/$this->call(PlansProductsTableSeeder::class);
      /*19*/$this->call(UsersCooperativesTableSeeder::class);
      /*20*/$this->call(SurveysTableSeeder::class);
      /*21*/$this->call(ShipmentsTableSeeder::class);
      /*22*/$this->call(TicketsTableSeeder::class);
      /*23*/$this->call(ProvidersTableSeeder::class);
      /*24*/$this->call(EventsTableSeeder::class);
      /*03*/$this->call(ReferenceAudioTableSeeder::class);
      /*25*/$this->call(ClaimsTableSeeder::class);
      /*25*/$this->call(ClaimImageTableSeeder::class);
      /*25*/$this->call(ClaimAudioTableSeeder::class);
      /*26*/$this->call(RequestsCollectionsTableSeeder::class);
      /*27*/$this->call(PricesTableSeeder::class);
      /*28*/$this->call(UsersSurveysTableSeeder::class);
      /*29*/$this->call(SendEmailsTableSeeder::class);
      /*29*/$this->call(ExpendituresTableSeeder::class);
      /*29*/$this->call(ReferenceImagesTableSeeder::class);
      /*03*/$this->call(ImageSurveysTableSeeder::class);
      /*03*/$this->call(DocumentsTableSeeder::class);
      /*03*/$this->call(GroupsTableSeeder::class);
      /*03*/$this->call(LinesTableSeeder::class);
      /*03*/$this->call(HistorysTableSeeder::class);
      /*03*/$this->call(BalancesTableSeeder::class);
      /*03*/$this->call(SolicitationsTableSeeder::class);
      /*00*/$this->call(GlobalConfigsTableSeeder::class);
      /*00*/$this->call(AdditionalBudgetsTableSeeder::class);
    }
}
