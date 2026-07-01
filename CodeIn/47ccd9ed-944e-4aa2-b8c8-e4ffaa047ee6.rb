#!/usr/bin/ruby
puts "Calculating"
begin
  first_number  = Integer(ARGV[0])
  second_number = Integer(ARGV[1])
rescue ArgumentError, TypeError
  abort "Please provide two integer arguments."
end
print "Args:",first_number,second_number,"
"
print(first_number + second_number)
