require_relative 'db_connect'

class AirDryer
  attr_accessor :id, :model, :vendor, :price, :princ_name, :sphere_name, :properties

  def initialize(params)
    @id = params[:id]
    @model = params[:model]
    @vendor = params[:vendor]
    @price = params[:price]
    # Використовуємо аліаси з SQL запиту
    @princ_name = params[:princofworkname]
    @sphere_name = params[:sphereofservicename]
    @properties = fetch_properties
  end

  def self.all
    sql = "SELECT airdryers.*, princsofwork.name AS princofworkname, spheresofservice.name AS sphereofservicename 
           FROM airdryers
           INNER JOIN princsofwork ON princsofwork.id=airdryers.princofworkid 
           INNER JOIN spheresofservice ON spheresofservice.id=airdryers.sphereofserviceid 
           ORDER BY airdryers.id"
    results = DBConnect.client.query(sql)
    results.map { |row| new(row) }
  end

  private

  def fetch_properties
    stmt = DBConnect.client.prepare("SELECT airdryerproperties.*, properties.name, properties.units FROM airdryerproperties INNER JOIN properties ON properties.id=airdryerproperties.propertyid WHERE airdryerid=?")
    result = stmt.execute(@id)
    result.to_a # Масив хешів властивостей
  end
end