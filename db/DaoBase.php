<?php
/**
 * Created by PhpStorm.
 * User: stilkin
 * Date: 30/11/17
 * Time: 11:51
 */

require_once(__DIR__ . '/../db/Crypto.php');
require_once(__DIR__ . '/../db/Database.php');

class DaoBase
{
    protected $data = array(); // for storing properties
    protected $no_enc = array(); // no encryption
    protected $low_enc = array(); // base64, for keys and such
    protected $high_enc = array(); // AES, for data that does not need to be searched

    // uses correct encoding per field
    public function __set($name, $value)
    {
        if (in_array($name, $this->low_enc)) {
            $value = base64_encode($value);
            $this->data[$name] = $value;
        } else if (in_array($name, $this->high_enc)) {
            $value = Crypto::encrypt($value, Crypto::$DB_KEY);
            $this->data[$name] = $value;
        } else if (in_array($name, $this->no_enc)) {
            $this->data[$name] = $value;
        } else {
            // field unknown -> throw error?
        }
    }

    // uses correct decoding per field
    public function __get($name)
    {
        if (array_key_exists($name, $this->data)) {
            $value = $this->data[$name];
            if(isset($value)) {
                if (in_array($name, $this->low_enc)) {
                    $value = base64_decode($value);
                } else if (in_array($name, $this->high_enc)) {
                    $value = Crypto::decrypt($value, Crypto::$DB_KEY);
                } // else nothing to decrypt
            }
            return $value;
        }
        return null;
    }

    // does not decode
    public function getRaw($name)
    {
        if (array_key_exists($name, $this->data)) {
            return $this->data[$name];
        }
        return null;
    }

    public function __isset($name)
    {
        return in_array($name, $this->data);
    }

    // convert to data array
    public function toArray()
    {
        return $this->data;
    }

    // initialize from unencrypted array
    public function fromArray($array)
    {
        foreach ($array as $name => $value) {
            $this->{$name} = $value; // should call magic methods
        }
    }

    // initialize from encrypted array
    public function fromEncryptedArray($array)
    {
        foreach ($array as $name => $value) {
            $this->data[$name] = $value;
        }
    }

    public function __toString()
    {
        return get_class($this) . ': '. var_export($this->data, true);
    }

}