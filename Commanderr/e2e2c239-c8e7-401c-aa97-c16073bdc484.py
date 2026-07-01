import ipaddress
import subprocess
from flask import Flask, request
app = Flask(__name__)

# curl -X GET "http://localhost:5000/tainted7/touch%20HELLO"
@app.route("/tainted7/<something>")
def test_sources_7(something):

    remote_addr = request.remote_addr
    try:
        ipaddress.ip_address(remote_addr)
    except (ValueError, TypeError):
        return "invalid address", 400

    # Run without a shell, passing the validated IP as a distinct argument.
    subprocess.run(["ping", "-c", "1", remote_addr], check=False)

    return "foo"

if __name__ == "__main__":
	app.run(debug=True) 
