require_relative 'db_connect'

class Property
  attr_accessor :id, :name, :units

  def initialize(id, name, units)
    @id = id
    @name = name
    @units = units
  end

  def self.all
    results = DBConnect.client.query("SELECT * FROM properties")
    results.map { |row| new(row[:id], row[:name], row[:units]) }
  end
end