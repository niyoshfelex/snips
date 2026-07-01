# frozen_string_literal: true

require "uri"
require "ipaddr"
require "resolv"

module Jobs

  class ConfirmSnsSubscription < ::Jobs::Base
    sidekiq_options retry: false

    def execute(args)
      return unless raw = args[:raw].presence
      return unless json = args[:json].presence
      return unless subscribe_url = json["SubscribeURL"].presence

      require "aws-sdk-sns"
      return unless Aws::SNS::MessageVerifier.new.authentic?(raw)

      # confirm subscription by visiting the URL.
      # Only allow http(s) schemes and reject private/loopback hosts to
      # avoid SSRF, command-pipe strings and file:// access.
      uri = begin
        URI.parse(subscribe_url)
      rescue URI::InvalidURIError
        return
      end
      return unless uri.is_a?(URI::HTTP) || uri.is_a?(URI::HTTPS)
      return unless %w[http https].include?(uri.scheme)

      begin
        addr = IPAddr.new(Resolv.getaddress(uri.host))
        return if addr.loopback? || addr.private? || addr.link_local?
      rescue Resolv::ResolvError, IPAddr::Error
        return
      end

      require "net/http"
      Net::HTTP.get_response(uri)
    end

  end

end
