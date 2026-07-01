// Ports the application is allowed to connect to. Reject anything else.
int[] allowedPorts = { 80, 443, 1434 };

if (!Int32.TryParse(Request.get_Item("remotePort"), out int rPort) ||
    Array.IndexOf(allowedPorts, rPort) < 0)
{
    throw new ArgumentException("The requested remote port is not permitted.");
}

// The target host is fixed to a trusted address rather than being attacker-controlled.
IPEndPoint endpoint = new IPEndPoint(address, rPort);
socket = new Socket(endpoint.AddressFamily,
SocketType.Stream, ProtocolType.Tcp);
socket.Connect(endpoint);
