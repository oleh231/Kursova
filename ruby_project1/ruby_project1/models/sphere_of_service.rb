require_relative 'db_connect'

class SphereOfService
  attr_accessor :id, :name

  def initialize(id, name)
    @id = id
    @name = name
  end

  def self.all
    results = DBConnect.client.query("SELECT * FROM spheresofservice")
    results.map { |row| new(row[:id], row[:name]) }
  end
end