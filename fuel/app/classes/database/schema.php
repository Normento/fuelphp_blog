<?php

class Database_Schema extends \Fuel\Core\Database_Schema
{
	/**
	 * Creates a table.
	 *
	 * @param   string    $table        the table name
	 * @param   array     $fields       the fields
	 * @param   array     $primary_keys the primary keys
	 * @param   bool      $if_not_exists whether to add IF NOT EXISTS
	 * @param   string    $engine       the table engine (MySQL)
	 * @param   string    $charset      the charset (MySQL)
	 * @param   array     $foreign_keys foreign keys
	 * @return  int       number of affected rows
	 */
	public function create_table($table, $fields, $primary_keys = array(), $if_not_exists = true, $engine = false, $charset = null, $foreign_keys = array())
	{
		// Détecter si on utilise PostgreSQL
		$is_postgres = false;
		if (method_exists($this->_connection, 'driver_name'))
		{
			$is_postgres = ($this->_connection->driver_name() === 'pgsql');
		}
		else
		{
			// Fallback: vérifier le DSN depuis la config
			$dsn = \Config::get('db.default.connection.dsn', '');
			$is_postgres = (strpos($dsn, 'pgsql:') === 0);
		}

		if ($is_postgres)
		{
			// Pour PostgreSQL, remplacer auto_increment par SERIAL
			$sql = 'CREATE TABLE';
			if ($if_not_exists)
			{
				$sql .= ' IF NOT EXISTS';
			}
			$sql .= ' '.$this->_connection->quote_identifier($table).' (';

			$field_strings = array();
			$check_constraints = array();
			foreach ($fields as $name => $field)
			{
				$field_string = $this->_connection->quote_identifier($name).' ';
				
				// Gérer SERIAL pour PostgreSQL
				if (isset($field['auto_increment']) && $field['auto_increment'] === true)
				{
					$field_string .= 'SERIAL';
					if (isset($field['NOT NULL']) && $field['NOT NULL'] === true)
					{
						$field_string .= ' NOT NULL';
					}
				}
				else
				{
					// Gérer ENUM pour PostgreSQL (convertir en VARCHAR avec CHECK)
					if (isset($field['type']) && $field['type'] == 'enum')
					{
						$field['type'] = 'varchar';
						if (isset($field['constraint']))
						{
							// Extraire les valeurs de l'enum
							$enum_values = $field['constraint'];
							if (is_string($enum_values))
							{
								// Format: "'', 'A', 'D'"
								preg_match_all("/'([^']*)'/", $enum_values, $matches);
								$enum_list = $matches[1];
								$max_length = max(array_map('strlen', $enum_list));
								$field['constraint'] = $max_length > 0 ? $max_length : 255;
								
								// Créer une contrainte CHECK
								$check_name = 'check_'.$name.'_enum';
								$quoted_values = array();
								foreach ($enum_list as $val)
								{
									$quoted_values[] = $this->_connection->quote($val);
								}
								$check_constraints[] = 'CONSTRAINT '.$check_name.' CHECK ('.$this->_connection->quote_identifier($name).' IN ('.implode(', ', $quoted_values).'))';
							}
						}
					}
					
					$field_string .= $this->_process_field_postgres($field);
				}

				$field_strings[] = $field_string;
			}

			$sql .= "\n\t".implode(",\n\t", $field_strings);

			if ( ! empty($primary_keys))
			{
				$primary_keys_quoted = array();
				foreach ($primary_keys as $key)
				{
					$primary_keys_quoted[] = $this->_connection->quote_identifier($key);
				}
				$sql .= ",\n\t".'PRIMARY KEY ('.implode(', ', $primary_keys_quoted).')';
			}

			// Ajouter les contraintes CHECK pour les ENUM
			if ( ! empty($check_constraints))
			{
				$sql .= ",\n\t".implode(",\n\t", $check_constraints);
			}

			$sql .= "\n);";

			return $this->_connection->query(0, $sql, false, null);
		}
		else
		{
			// Comportement par défaut pour MySQL
			return parent::create_table($table, $fields, $primary_keys, $if_not_exists, $engine, $charset, $foreign_keys);
		}
	}

	/**
	 * Process a field for PostgreSQL
	 */
	protected function _process_field_postgres($field)
	{
		$sql = '';

		if ( ! isset($field['type']))
		{
			throw new \Database_Exception('Field type is required.');
		}

		// Convertir les types MySQL vers PostgreSQL
		$type = $field['type'];
		
		// Mapping des types MySQL vers PostgreSQL
		$type_map = array(
			'tinyint' => 'smallint',
			'smallint' => 'smallint',
			'int' => 'integer',
			'integer' => 'integer',
			'bigint' => 'bigint',
			'varchar' => 'varchar',
			'char' => 'char',
			'text' => 'text',
			'blob' => 'bytea',
			'decimal' => 'numeric',
			'float' => 'real',
			'double' => 'double precision',
			'date' => 'date',
			'time' => 'time',
			'datetime' => 'timestamp',
			'timestamp' => 'timestamp',
			'bool' => 'boolean',
			'boolean' => 'boolean',
		);

		// Utiliser le mapping si disponible, sinon utiliser le type tel quel
		if (isset($type_map[$type]))
		{
			$sql .= $type_map[$type];
		}
		else
		{
			// Essayer avec datatype() mais mapper "string" vers "varchar"
			$datatype_result = $this->_connection->datatype($type);
			if (is_array($datatype_result))
			{
				$mapped_type = isset($datatype_result['type']) ? $datatype_result['type'] : 'text';
				if ($mapped_type === 'string')
				{
					$mapped_type = 'varchar';
				}
				$sql .= $mapped_type;
			}
			else
			{
				$sql .= ($datatype_result === 'string') ? 'varchar' : $datatype_result;
			}
		}

		// Pour PostgreSQL, les types integer/bigint/smallint n'acceptent pas de contrainte de taille
		$integer_types = array('integer', 'int', 'bigint', 'smallint', 'serial', 'bigserial');
		$needs_constraint = !in_array(strtolower($sql), $integer_types);

		if (isset($field['constraint']) && $needs_constraint)
		{
			if (is_array($field['constraint']))
			{
				$sql .= '('.implode(',', $field['constraint']).')';
			}
			else
			{
				$sql .= '('.$field['constraint'].')';
			}
		}

		// PostgreSQL n'a pas UNSIGNED
		// if (isset($field['unsigned']) && $field['unsigned'] === true)
		// {
		// 	$sql .= ' UNSIGNED';
		// }

		if (isset($field['NOT NULL']) && $field['NOT NULL'] === true)
		{
			$sql .= ' NOT NULL';
		}
		elseif (isset($field['null']) && $field['null'] === true)
		{
			$sql .= ' NULL';
		}

		if (isset($field['default']) && $field['default'] !== false && $field['default'] !== null)
		{
			$sql .= ' DEFAULT '.$this->_connection->quote($field['default']);
		}

		return $sql;
	}

	/**
	 * Creates an index on that table.
	 * Override pour PostgreSQL avec IF NOT EXISTS
	 */
	public function create_index($table, $index_columns, $index_name = '', $index = '')
	{
		// Détecter si on utilise PostgreSQL
		$is_postgres = false;
		if (method_exists($this->_connection, 'driver_name'))
		{
			$is_postgres = ($this->_connection->driver_name() === 'pgsql');
		}
		else
		{
			$dsn = \Config::get('db.default.connection.dsn', '');
			$is_postgres = (strpos($dsn, 'pgsql:') === 0);
		}

		if ($is_postgres)
		{
			// Pour PostgreSQL, utiliser CREATE INDEX IF NOT EXISTS
			static $accepted_index = array('UNIQUE', 'FULLTEXT', 'SPATIAL', 'NONCLUSTERED', 'PRIMARY');
			$index !== '' and $index = strtoupper($index);

			if (empty($index_name))
			{
				if (is_array($index_columns))
				{
					foreach ($index_columns as $key => $value)
					{
						if (is_numeric($key))
						{
							$index_name .= ($index_name == '' ? '' : '_').$value;
						}
						else
						{
							$index_name .= ($index_name == '' ? '' : '_').str_replace(array('(', ')', ' '), '', $key);
						}
					}
				}
				else
				{
					$index_name = $index_columns;
				}
			}

			$sql = 'CREATE';
			if ($index == 'UNIQUE')
			{
				$sql .= ' UNIQUE';
			}
			$sql .= ' INDEX IF NOT EXISTS '.$this->_connection->quote_identifier($index_name);
			$sql .= ' ON '.$this->_connection->quote_identifier($table);

			if (is_array($index_columns))
			{
				$cols = array();
				foreach ($index_columns as $key => $value)
				{
					if (is_numeric($key))
					{
						$cols[] = $this->_connection->quote_identifier($value);
					}
					else
					{
						$cols[] = $this->_connection->quote_identifier($key).' '.$value;
					}
				}
				$sql .= ' ('.implode(', ', $cols).')';
			}
			else
			{
				$sql .= ' ('.$this->_connection->quote_identifier($index_columns).')';
			}

			return $this->_connection->query(0, $sql, false, null);
		}
		else
		{
			// Comportement par défaut pour MySQL
			return parent::create_index($table, $index_columns, $index_name, $index);
		}
	}
}

