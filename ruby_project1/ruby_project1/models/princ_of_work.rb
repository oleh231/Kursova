require_relative 'db_connect'

class PrincOfWork
  attr_accessor :id, :name

  def initialize(id, name)
    @id = id
    @name = name
  end

  def self.all
    results = DBConnect.client.query("SELECT * FROM princsofwork")
    results.map { |row| new(row[:id], row[:name]) }
  end
end